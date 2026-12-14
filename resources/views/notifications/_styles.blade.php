<style>
    .bg-white {
        background-color: #eeeeee !important;
    }

    .notification-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background-color: #ffffff;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .notification-row:hover {
        background-color: #f8fafc;
        border-color: #cbd5e1;
    }

    .notification-row.is-unread {
        background-color: #f5f7ff;
        border-color: #c7d2fe;
        border-left: 3px solid #4f46e5;
    }

    .notification-link-area {
        flex: 1;
        min-width: 0;
        text-decoration: none !important;
        color: inherit !important;
    }

    .notification-icon-box {
        width: 28px;
        height: 28px;
        min-width: 28px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #eef2ff;
        color: #4f46e5;
        border: 1px solid #c7d2fe;
        overflow: hidden;
        font-size: 12px;
    }

    .notification-icon-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .unread-dot {
        display: inline-block;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background-color: #4f46e5;
        margin-right: 6px;
        vertical-align: middle;
    }
</style>
