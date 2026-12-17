<style>
    .page-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 20px;
    }

    .page-head h1 { font-size: 24px; }
    .page-head p { margin-top: 5px; color: var(--muted); font-size: 13px; }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 11px 18px;
        border: 0;
        border-radius: 12px;
        background: var(--green);
        color: #fff;
        font-size: 13px;
        font-weight: 750;
        transition: .2s;
    }

    .btn:hover { background: var(--dark-green); }
    .btn-light { background: #eef5e8; color: var(--dark-green); }
    .btn-light:hover { background: #e2eed9; }
    .btn-danger { background: #fff1ec; color: #b4472e; }
    .btn-danger:hover { background: #ffe2d9; }
    .btn-sm { padding: 8px 12px; font-size: 12px; border-radius: 10px; }

    .search-form { display: flex; gap: 10px; margin-bottom: 18px; }

    .search-form input {
        flex: 1;
        max-width: 360px;
        padding: 11px 14px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: #fff;
        font-size: 13px;
    }

    .table-wrap {
        overflow-x: auto;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 20px;
    }

    table.product-table { width: 100%; border-collapse: collapse; min-width: 720px; }

    .product-table th {
        padding: 15px 18px;
        background: #f7fbf2;
        color: #7d8f7f;
        font-size: 11px;
        letter-spacing: .8px;
        text-align: left;
        text-transform: uppercase;
    }

    .product-table td {
        padding: 14px 18px;
        border-top: 1px solid #eef2e9;
        font-size: 13px;
        vertical-align: middle;
    }

    .product-cell { display: flex; align-items: center; gap: 12px; }

    .product-thumb {
        width: 48px;
        height: 48px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        overflow: hidden;
        border-radius: 13px;
        background: #eaf7dd;
        font-size: 22px;
    }

    .product-thumb img { width: 100%; height: 100%; object-fit: cover; }

    .badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #e9f8dc;
        color: var(--dark-green);
        font-size: 11px;
        font-weight: 750;
    }

    .badge-low { background: #fff3d0; color: #8a6a10; }
    .badge-out { background: #ffe5dd; color: #a44c37; }

    .actions { display: flex; gap: 7px; flex-wrap: wrap; }

    .empty-state { padding: 55px 20px; color: var(--muted); text-align: center; }
    .empty-state .icon { margin-bottom: 10px; font-size: 44px; }

    .pagination-simple {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 18px;
        color: var(--muted);
        font-size: 12px;
    }

    .pagination-simple .btn[aria-disabled="true"] { opacity: .45; pointer-events: none; }

    .form-card {
        max-width: 760px;
        padding: 28px;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 22px;
    }

    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
    .form-group { display: flex; flex-direction: column; gap: 7px; }
    .form-group.full { grid-column: 1 / -1; }
    .form-group label { font-size: 13px; font-weight: 750; }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dbe5d4;
        border-radius: 12px;
        background: #fcfef9;
        font-size: 14px;
        outline: none;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: var(--green);
        box-shadow: 0 0 0 3px #278b4520;
    }

    .form-group textarea { min-height: 110px; resize: vertical; }
    .form-group .error { color: #b4472e; font-size: 12px; }
    .form-group .hint { color: var(--muted); font-size: 11px; }
    .current-image { width: 110px; height: 110px; object-fit: cover; border-radius: 14px; border: 1px solid var(--border); }
    .form-actions { display: flex; gap: 10px; margin-top: 24px; }

    .detail-card { display: grid; grid-template-columns: 260px 1fr; gap: 28px; max-width: 860px; padding: 28px; background: #fff; border: 1px solid var(--border); border-radius: 22px; }
    .detail-image { width: 100%; aspect-ratio: 1; display: grid; place-items: center; overflow: hidden; border-radius: 18px; background: #eaf7dd; font-size: 70px; }
    .detail-image img { width: 100%; height: 100%; object-fit: cover; }
    .detail-info h2 { font-size: 24px; margin: 12px 0 8px; }
    .detail-price { color: var(--green); font-size: 26px; font-weight: 850; margin-bottom: 14px; }
    .detail-info p { color: #5d705f; font-size: 14px; line-height: 1.8; }
    .detail-meta { margin-top: 18px; color: var(--muted); font-size: 12px; }

    @media (max-width: 760px) {
        .form-grid, .detail-card { grid-template-columns: 1fr; }
        .form-card, .detail-card { padding: 20px; }
    }
</style>