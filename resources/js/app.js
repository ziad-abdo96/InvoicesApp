import { Channel } from 'laravel-echo';
import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();
$(document).ready(function() {
    var channel = Echo.private('Notifications.' + userId);

    channel.notification(function (data) {
        alert(data.message);

        // تحقق من وجود العنصر قبل محاولة الإضافة
        if ($('.main-notification-list').length) {
            $('.main-notification-list').prepend(`
                <a class="d-flex p-3 border-bottom" href="${data.url}?notification_id=${data.notification_id}">
                    <div class="notifyimg bg-pink">
                        <i class="la la-file-alt text-white"></i>
                    </div>
                    <div class="mr-3">
                        <h5 class="notification-label mb-1">${data.message}</h5>
                    </div>
                    <div class="mr-auto">
                        <i class="las la-angle-left text-left text-muted"></i>
                    </div>
                </a>
            `);
        } else {
            console.error("Element '.main-notification-list' not found in DOM.");
        }
    });
});
