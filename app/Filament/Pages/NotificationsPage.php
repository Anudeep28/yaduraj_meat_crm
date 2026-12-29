<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class NotificationsPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-bell';

    protected static ?string $navigationLabel = 'Notifications';

    protected static ?string $slug = 'notifications';

    protected static ?int $navigationSort = 0;

    protected static string $view = 'filament.pages.notifications';

    public function getTitle(): string
    {
        return 'Notifications';
    }

    public array $notifications = [];

    public static function canAccess(): bool
    {
        return auth()->check();
    }

    public static function getNavigationBadge(): ?string
    {
        $count = auth()->user()?->unreadNotifications()->count() ?? 0;

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public function mount(): void
    {
        $this->load();
    }

    public function load(): void
    {
        $this->notifications = auth()->user()
            ->notifications()
            ->latest()
            ->limit(100)
            ->get()
            ->map(fn ($notification) => [
                'id' => $notification->id,
                'title' => $notification->data['title'] ?? 'Notification',
                'body' => $notification->data['body'] ?? '',
                'color' => $notification->data['color'] ?? 'gray',
                'read' => $notification->read_at !== null,
                'created_at' => $notification->created_at?->diffForHumans() ?? '',
                'created_full' => $notification->created_at?->format('d M Y, h:i A') ?? '',
            ])
            ->all();
    }

    public function markRead(string $id): void
    {
        auth()->user()
            ->notifications()
            ->where('id', $id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $this->load();
    }

    public function markAllRead(): void
    {
        auth()->user()->unreadNotifications->markAsRead();

        $this->load();
    }

    public function deleteNotification(string $id): void
    {
        auth()->user()->notifications()->where('id', $id)->delete();

        $this->load();
    }
}
