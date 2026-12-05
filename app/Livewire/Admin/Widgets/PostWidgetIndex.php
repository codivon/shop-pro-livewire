<?php

namespace App\Livewire\Admin\Widgets;

use Livewire\Attributes\Title;

/**
 * پورت PostWidgetController::index — همان الگوی WidgetIndex ولی page='posts'
 * (route ساده: بدون پارامتر page)
 *
 * فاز ۲۴۷ — گام «صفحه‌ها» (کارت‌ها) هم در این کلاس به‌ارث می‌رسد؛
 * فقط عنوان‌ها و روت‌ها رونویسی می‌شود.
 */
#[Title('ابزارک‌های مقالات')]
class PostWidgetIndex extends WidgetIndex
{
    public string $page = 'posts';

    public function routePrefix(): string
    {
        return 'np.posts-widgets';
    }

    public function pageTitle(): string
    {
        return 'ابزارک‌های مقالات';
    }

    public function pageLabel(): string
    {
        return 'مقالات';
    }

    /** عنوان بزرگ گام کارت‌ها (فاز ۲۴۷) */
    public function pagesTitle(): string
    {
        return 'صفحه‌های مقالات';
    }

    public function pagesSubtitle(): string
    {
        return 'هر کارت یک چیدمان کامل از ابزارک‌های مقالات است؛ روی کارت بزنید تا ابزارک‌های آن صفحه را بچینید. صفحهٔ «فعال» همانی است که در /blog نمایش داده می‌شود.';
    }

    public function builderRoute(): ?string
    {
        try {
            return route('np.widgets.posts-builder');
        } catch (\Throwable) {
            return null;
        }
    }

    /** مسیر ویجت‌ساز مقالات با حفظ صفحهٔ باز (فاز ۲۴۷) */
    public function builderRouteWithPage(): ?string
    {
        if ($this->pageId === null) {
            return $this->builderRoute();
        }

        try {
            return route('np.widgets.posts-builder', ['pageId' => $this->pageId]);
        } catch (\Throwable) {
            return $this->builderRoute();
        }
    }

    /** ویوی مخصوص صفحه مقالات (مارک‌آپ مشترک با widgets.blade.php) */
    public function render()
    {
        return view('admin-panel::livewire.admin.widgets.posts-widgets')
            ->layout('admin-panel::layout');
    }
}
