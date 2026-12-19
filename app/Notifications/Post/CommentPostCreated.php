<?php

namespace App\Notifications\Post;

use App\Models\Comment;
use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushMessage;
use NotificationChannels\WebPush\WebPushChannel;

class CommentPostCreated extends Notification implements ShouldQueue
{
    use Queueable;
    public $comment;
    public $tries = 3;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Comment $comment)
    {
        $this->comment = $comment;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database', WebPushChannel::class];
    }

    /**
     * Get the array representation of the notification.
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        /* فاز ۲۹۲ — دیدگاه مهمان (بدون حساب کاربری) هم اعلان می‌دهد؛
           نام از ستون name دیدگاه یا «کاربر مهمان» می‌آید.
           قبلاً دسترسی comment->user->full_name روی دیدگاه مهمان (user_id=null)
           خطای «member function full_name() on null» می‌داد و اعلان ثبت نمی‌شد.
           فاز ۲۲ — همگام‌سازی نام: اولویت با نام کامل پروفایل، سپس نام
           تایپ‌شدهٔ خود دیدگاه (name)، بعد نام کاربری — دیگر username خام
           جای «نام و نام‌خانوادگی» را نمی‌گیرد. */
        $name = $this->comment->user
            ? (trim((string) $this->comment->user->full_name) !== ''
                ? $this->comment->user->full_name
                : ($this->comment->name ?: ($this->comment->user->username ?? '')))
            : ($this->comment->name ?: 'کاربر مهمان');
        if (trim((string) $name) === '') {
            $name = 'کاربر مهمان';
        }
        return [
            'message' => 'شما یک نظر جدید از بخش مقالات،از کاربر "'. $name . '" دارید.'
        ];
    }
    public function databaseType()
    {
        return 'CommentPostCreated';
    }


    public function toWebPush($notifiable, $notification)
    {
        /* فاز ۲۹۲ — نال‌امنی برای دیدگاه مهمان (هم‌قرارداد toArray) */
        $name = $this->comment->user
            ? ($this->comment->user->full_name ?: ($this->comment->user->username ?? ''))
            : ($this->comment->name ?: 'کاربر مهمان');
        if (trim((string) $name) === '') {
            $name = 'کاربر مهمان';
        }
        return (new WebPushMessage)
            ->title('نظر جدید در سایت')
            ->icon(option('info_icon', asset('vendor/front-assets/images/favicon-32x32.png')))
            ->body($name)
            ->options(['TTL' => 1000])
            ->data(['link' => route('np.comments.posts')]);
    }
}
