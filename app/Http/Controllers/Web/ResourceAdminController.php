<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\StoreCarrierRequest;
use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\StorePortRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\AppNotification;
use App\Models\Article;
use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Country;
use App\Models\Location;
use App\Models\NegativeWord;
use App\Models\Port;
use App\Models\PositiveWord;
use App\Models\Setting;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\DashboardMetricsService;
use App\Services\External\NewsIntelligenceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ResourceAdminController extends Controller
{
    public function __construct(
        private readonly DashboardMetricsService $metricsService,
        private readonly AuditLogService $auditLogService,
        private readonly NewsIntelligenceService $newsService,
    ) {}

    public function carriers(Request $request): View
    {
        $carrierKpis = $this->metricsService->buildCarrierKpis($request->user())->keyBy('id');
        $carriers = Carrier::query()->orderBy('name')->get();

        return view('resources.carriers', [
            'carriers' => $carriers,
            'carrierKpis' => $carrierKpis,
        ]);
    }

    public function storeCarrier(StoreCarrierRequest $request): RedirectResponse
    {
        $carrier = Carrier::query()->create($request->validated());

        $this->auditLogService->record(
            actor: $request->user(),
            action: 'CARRIER_CREATED',
            entityType: 'Carrier',
            entityId: $carrier->id,
            description: "Created carrier {$carrier->code} ({$carrier->name}).",
            newValues: $carrier->toArray(),
        );

        return back()->with('status', "Carrier {$carrier->name} added.");
    }

    public function locations(Request $request): View
    {
        $locations = Location::query()->orderBy('country_name')->orderBy('name')->get();
        $ports = Port::query()->orderByDesc('is_strategic_hub')->orderBy('name')->paginate(15);

        return view('resources.locations', [
            'locations' => $locations,
            'ports' => $ports,
        ]);
    }

    public function storeLocation(StoreLocationRequest $request): RedirectResponse
    {
        $location = Location::query()->create($request->validated());

        $this->auditLogService->record(
            actor: $request->user(),
            action: 'LOCATION_CREATED',
            entityType: 'Location',
            entityId: $location->id,
            description: "Added logistics location {$location->code} ({$location->name}).",
            newValues: $location->toArray(),
        );

        return back()->with('status', "Location {$location->name} added.");
    }

    public function storePort(StorePortRequest $request): RedirectResponse
    {
        $port = Port::query()->create($request->validated());

        $this->auditLogService->record(
            actor: $request->user(),
            action: 'PORT_CREATED',
            entityType: 'Port',
            entityId: $port->id,
            description: "Added port {$port->name} ({$port->unlocode}).",
            newValues: $port->toArray(),
        );

        return back()->with('status', "Port {$port->name} added to World Port Index.");
    }

    public function notifications(Request $request): View
    {
        $notifications = $request->user()->appNotifications()->with('shipment:id,shipment_number')->paginate(20);

        return view('resources.notifications', [
            'notifications' => $notifications,
        ]);
    }

    public function markNotificationRead(Request $request, AppNotification $notification): RedirectResponse
    {
        if ((int) $notification->user_id !== (int) $request->user()->id) {
            abort(403, 'Forbidden.');
        }

        $notification->update(['read_at' => now()]);

        return back();
    }

    public function markAllNotificationsRead(Request $request): RedirectResponse
    {
        $request->user()->appNotifications()->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('status', 'All notifications marked as read.');
    }

    // Admin Only Management Views
    public function users(): View
    {
        return view('admin.users', [
            'users' => User::query()->orderBy('role')->orderBy('name')->get(),
        ]);
    }

    public function storeUser(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'company_name' => $data['company_name'] ?? null,
            'phone' => $data['phone'] ?? null,
            'country_code' => strtoupper($data['country_code'] ?? 'ID'),
            'is_active' => $data['is_active'] ?? true,
            'email_verified_at' => now(),
        ]);

        $this->auditLogService->record(
            actor: $request->user(),
            action: 'USER_CREATED',
            entityType: 'User',
            entityId: $user->id,
            description: "Created user {$user->email} with role {$user->role}.",
            newValues: $user->only(['name', 'email', 'role', 'company_name']),
        );

        return back()->with('status', "User {$user->name} ({$user->role}) created.");
    }

    public function updateUser(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $old = $user->only(['name', 'email', 'role', 'is_active']);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'company_name' => $data['company_name'] ?? null,
            'phone' => $data['phone'] ?? null,
            'country_code' => strtoupper($data['country_code'] ?? $user->country_code),
            'is_active' => $request->boolean('is_active', true),
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        $this->auditLogService->record(
            actor: $request->user(),
            action: 'USER_UPDATED',
            entityType: 'User',
            entityId: $user->id,
            description: "Updated user {$user->email} ({$user->role}).",
            oldValues: $old,
            newValues: $user->only(['name', 'email', 'role', 'is_active']),
        );

        return back()->with('status', "User {$user->name} updated.");
    }

    public function settings(): View
    {
        return view('admin.settings', [
            'delayThreshold' => (int) Setting::getValue('delay_threshold_hours', 12),
            'companyName' => (string) Setting::getValue('company_name', 'Nusantara Global Freight'),
            'positiveWords' => PositiveWord::query()->orderBy('word')->get(),
            'negativeWords' => NegativeWord::query()->orderBy('word')->get(),
            'articles' => Article::query()->with(['author:id,name', 'country:id,iso2,name'])->latest()->get(),
            'countries' => Country::query()->orderBy('name')->get(['id', 'iso2', 'name', 'flag_emoji']),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'delay_threshold_hours' => ['required', 'integer', 'min:1', 'max:168'],
            'company_name' => ['required', 'string', 'max:150'],
        ]);

        $oldThreshold = Setting::getValue('delay_threshold_hours', 12);

        Setting::setValue('delay_threshold_hours', $validated['delay_threshold_hours'], $request->user()->id);
        Setting::setValue('company_name', $validated['company_name'], $request->user()->id);

        $this->auditLogService->record(
            actor: $request->user(),
            action: 'SETTINGS_UPDATED',
            entityType: 'Setting',
            entityId: null,
            description: "Updated delay threshold from {$oldThreshold}h to {$validated['delay_threshold_hours']}h.",
            oldValues: ['delay_threshold_hours' => $oldThreshold],
            newValues: $validated,
        );

        return back()->with('status', 'System threshold configuration saved.');
    }

    public function storeLexiconWord(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'polarity' => ['required', 'string', 'in:positive,negative'],
            'word' => ['required', 'string', 'max:80'],
            'weight' => ['required', 'numeric', 'min:0.5', 'max:5'],
            'category' => ['required', 'string', 'max:50'],
        ]);

        $word = strtolower(trim($validated['word']));

        if ($validated['polarity'] === 'positive') {
            PositiveWord::query()->updateOrCreate(
                ['word' => $word],
                ['weight' => $validated['weight'], 'category' => $validated['category']],
            );
        } else {
            NegativeWord::query()->updateOrCreate(
                ['word' => $word],
                ['weight' => $validated['weight'], 'category' => $validated['category']],
            );
        }

        $this->newsService->reanalyzeAllCachedNews();

        return back()->with('status', "Lexicon word '{$word}' saved and cached news sentiment re-scored.");
    }

    public function destroyLexiconWord(string $polarity, int $id): RedirectResponse
    {
        if ($polarity === 'positive') {
            PositiveWord::query()->findOrFail($id)->delete();
        } elseif ($polarity === 'negative') {
            NegativeWord::query()->findOrFail($id)->delete();
        } else {
            abort(404);
        }

        $this->newsService->reanalyzeAllCachedNews();

        return back()->with('status', 'Lexicon word removed and sentiment scores refreshed.');
    }

    public function storeArticle(StoreArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $article = Article::query()->create([
            'author_id' => $request->user()->id,
            'country_id' => $data['country_id'] ?? null,
            'title' => $data['title'],
            'slug' => Str::slug($data['title']).'-'.Str::lower(Str::random(5)),
            'category' => $data['category'],
            'risk_outlook' => $data['risk_outlook'],
            'summary' => $data['summary'],
            'content' => $data['content'],
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->auditLogService->record(
            actor: $request->user(),
            action: 'ARTICLE_PUBLISHED',
            entityType: 'Article',
            entityId: $article->id,
            description: "Published risk intelligence article: {$article->title}.",
        );

        return back()->with('status', "Analysis article '{$article->title}' published.");
    }

    public function auditLogs(Request $request): View
    {
        $query = AuditLog::query()->latest('created_at');

        if ($action = $request->query('action')) {
            $query->where('action', (string) $action);
        }

        if ($role = $request->query('role')) {
            $query->where('actor_role', (string) $role);
        }

        return view('admin.audit-logs', [
            'logs' => $query->paginate(25)->withQueryString(),
            'actions' => AuditLog::query()->distinct()->orderBy('action')->pluck('action'),
        ]);
    }
}
