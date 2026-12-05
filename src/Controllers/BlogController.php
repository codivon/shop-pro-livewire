<?php

namespace Themes\SaniarTheme\src\Controllers;

use App\Models\Admin;
use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Tag;
use App\Notifications\Post\CommentPostCreated;
use App\Traits\LogsSearch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    use LogsSearch;
    public function index()
    {
        /* فاز ۲۴۷ — صفحه‌ساز ابزارک‌ها: ابزارک‌های «صفحهٔ فعال» بخش مقالات
         * رندر می‌شوند (چیدمان‌های چندگانه از پنل مدیریت). */
        $widgets = saniar_page_widgets('posts');

        return view('front::blogs.index', compact('widgets'));
    }

}
