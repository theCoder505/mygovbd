<style>
    .service-icon-thumb {
        width: 44px;
        height: 44px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
    }
    .service-icon-placeholder {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eef2ff;
        color: #4f46e5;
        border: 1px solid #c7d2fe;
    }
    .service-drag-row {
        transition: background-color 0.15s ease, opacity 0.15s ease;
    }
    .service-drag-row.is-dragging {
        opacity: 0.45;
        background-color: #eef2ff !important;
    }
    .service-drag-row.drag-over-row {
        box-shadow: inset 0 2px 0 0 #4f46e5;
    }
    .drag-handle {
        cursor: grab;
        color: #64748b;
        padding: 4px 6px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .drag-handle:hover {
        background-color: #e2e8f0;
        color: #0f172a;
    }
    .drag-handle:active {
        cursor: grabbing;
    }
</style>
