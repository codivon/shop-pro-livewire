{{-- ============================================================
    VITRIN Theme — B-30 گزارش روزانه (Daily Digest Newsletter)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — iconline (ico + t1/t2 + button)
    داده:    AJAX فرم عضویت خبرنامه — ذخیره در جدول newsletters
    آپشن‌ها: title, subtitle, bg_style, bg_custom, container, mt, mb,
    form_title, button_text, email_placeholder, success_msg
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitNlId = 'vit-digest-' . ($widget->id ?? uniqid());
    $vitTitle = trim($widget->option('form_title', '')) ?: 'گزارش روزانه مجله';
    $vitBtn = trim($widget->option('button_text', '')) ?: 'عضویت';
    $vitPh = trim($widget->option('email_placeholder', '')) ?: 'ایمیل شما';
    $vitSuccess = trim($widget->option('success_msg', '')) ?: 'عضویت شما با موفقیت ثبت شد';
@endphp
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="{{ $widget->option('container', 'wrap') === 'full' ? '' : 'wrap' }}">
        <div class="iconline">
            <span class="ico soft-red"><svg class="ic ic20"><use href="#i-mail"/></svg></span>
            <div>
                <div class="t1">{{ $vitTitle }}</div>
                <div class="t2">هر صبح ساعت ۸ در ایمیل شما</div>
            </div>
            <form id="{{ $vitNlId }}" action="{{ route('front.newsletter.subscribe') }}" method="POST" class="row g8 ms-auto" data-nl-digest>
                @csrf
                <input class="inp" name="contact" type="email" placeholder="{{ $vitPh }}" required style="width:200px">
                <button class="btn btn-soft-red btn-sm" type="submit">{{ $vitBtn }}</button>
            </form>
        </div>
        <div class="vit-nl-msg fs11 tc mt8" style="display:none"></div>
    </div>
    <script>
    (function(){
        var f=document.getElementById('{{ $vitNlId }}');
        if(!f)return;
        f.addEventListener('submit',function(e){
            e.preventDefault();
            var fd=new FormData(f);
            fetch(f.action,{method:'POST',body:fd,headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}})
            .then(function(r){return r.json();})
            .then(function(d){
                var m=f.closest('section').querySelector('.vit-nl-msg');
                if(m){m.style.display='block';m.className='vit-nl-msg fs11 tc mt8 '+(d.success?'green fw8':'red fw7');m.textContent=d.message||'{{ $vitSuccess }}';}
                if(d.success)f.reset();
            }).catch(function(){
                var m=f.closest('section').querySelector('.vit-nl-msg');
                if(m){m.style.display='block';m.className='vit-nl-msg fs11 tc mt8 red fw7';m.textContent='خطا در ثبت. مجدد تلاش کنید.';}
            });
        });
    })();
    </script>
</section>
