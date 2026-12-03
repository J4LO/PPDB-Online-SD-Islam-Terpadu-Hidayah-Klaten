@if(session('error') || session('success'))
<div id="notification" class="notification {{ session('error') ? 'error' : 'success' }}">
    <div class="notification-icon">
        @if(session('error'))
        <i class="fas fa-exclamation-circle"></i>
        @else
        <i class="fas fa-check-circle"></i>
        @endif
    </div>
    <div class="notification-content">
        {{ session('error') ?? session('success') }}
    </div>
    <button type="button" class="notification-close" onclick="closeNotification()" aria-label="Close">
        <i class="fas fa-times"></i>
    </button>
</div>
@endif

<style>
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        max-width: 350px;
        padding: 15px 20px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 9999;
        animation: slideIn 0.5s ease-out;
    }

    .notification.error {
        background-color: #f8d7da;
        border-left: 4px solid #dc3545;
    }

    .notification.success {
        background-color: #d4edda;
        border-left: 4px solid #28a745;
    }

    .notification-icon {
        font-size: 24px;
        margin-right: 15px;
        flex-shrink: 0;
    }

    .notification.error .notification-icon {
        color: #dc3545;
    }

    .notification.success .notification-icon {
        color: #28a745;
    }

    .notification-content {
        flex-grow: 1;
        font-size: 14px;
        line-height: 1.5;
        margin-right: 15px;
    }

    .notification-close {
        background: none;
        border: none;
        color: #6c757d;
        cursor: pointer;
        font-size: 16px;
        padding: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        transition: background-color 0.3s ease;
    }

    .notification-close:hover {
        background-color: rgba(108, 117, 125, 0.2);
    }

    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }

        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
</style>

<script>
    function closeNotification() {
        const notification = document.getElementById('notification');
        notification.style.animation = 'slideOut 0.5s ease-in forwards';
        setTimeout(() => {
            notification.style.display = 'none';
        }, 500);
    }

    // Auto close after 5 seconds
    setTimeout(closeNotification, 5000);
</script>