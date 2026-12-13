<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Produk - PizzaMozza</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            margin: 0;
            background: #f7f5f2;
            color: #3d3029;
        }

        /* =====================================
           SIDEBAR
        ===================================== */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 265px;
            background: #941919;
            color: #fff;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            height: 88px;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, .15);
            flex-shrink: 0;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #b52d2d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 23px;
            font-weight: 700;
            line-height: 1.1;
        }

        .brand-subtitle {
            margin-top: 4px;
            font-size: 11px;
            color: #f5dede;
        }

        .sidebar-menu {
            padding: 24px 15px;
        }

        .menu-title {
            margin: 0 12px 12px;
            color: #f5dede;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .menu-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .menu-item {
            margin-bottom: 5px;
        }

        .menu-link {
            min-height: 45px;
            padding: 0 14px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s ease;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #b52d2d;
            color: #fff;
        }

        .menu-icon {
            width: 22px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 16px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 18px 16px;
            border-top: 1px solid rgba(255, 255, 255, .15);
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 15px;
            padding: 5px 6px;
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #b52d2d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .profile-info strong {
            display: block;
            color: #fff;
            font-size: 12px;
        }

        .profile-info span {
            display: block;
            margin-top: 4px;
            color: #f5dede;
            font-size: 10px;
        }

        .logout-button {
            width: 100%;
            height: 38px;
            border: none;
            border-radius: 8px;
            background: #fff;
            color: #941919;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s ease;
        }

        .logout-button:hover {
            background: #f5dede;
        }

        /* =====================================
           MAIN CONTENT
        ===================================== */

        .main {
            margin-left: 265px;
            width: calc(100% - 265px);
            min-height: 100vh;
        }

        .topbar {
            min-height: 72px;
            padding: 12px 34px;
            background: #fff;
            border-bottom: 1px solid #e8e8e8;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        .topbar-admin {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-info {
            text-align: right;
        }

        .topbar-info strong {
            display: block;
            font-size: 13px;
            color: #333;
        }

        .topbar-info span {
            display: block;
            margin-top: 4px;
            font-size: 10px;
            color: #999;
        }

        .topbar-avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            background: #fff0f0;
            color: #941919;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        /* =====================================
           PAGE CONTENT
        ===================================== */

        .content {
            padding: 30px 32px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .page-title {
            font-size: 25px;
            font-weight: 700;
            color: #342820;
        }

        .page-description {
            margin-top: 8px;
            font-size: 13px;
            color: #8a7d75;
        }

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 8px;
            background: #941919;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s ease;
            white-space: nowrap;
        }

        .btn-add:hover {
            background: #b52d2d;
        }

        /* =====================================
           ALERT
        ===================================== */

        .alert-success {
            padding: 14px 18px;
            margin-bottom: 20px;
            border: 1px solid #b9e5c5;
            border-radius: 9px;
            background: #e8f7ed;
            color: #23733a;
            font-size: 13px;
        }

        .alert-error {
            padding: 14px 18px;
            margin-bottom: 20px;
            border: 1px solid #f1c7c3;
            border-radius: 9px;
            background: #fff0ef;
            color: #a92820;
            font-size: 13px;
        }

        /* =====================================
           TABLE CARD
        ===================================== */

        .table-card {
            background: #fff;
            border: 1px solid #e5ded9;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(61, 48, 41, .05);
        }

        .table-heading {
            padding: 20px 22px;
            border-bottom: 1px solid #e5ded9;
        }

        .table-heading h2 {
            font-size: 17px;
            font-weight: 700;
            color: #342820;
        }

        .table-heading p {
            margin-top: 6px;
            font-size: 12px;
            color: #8a7d75;
        }

        /* =====================================
           PRODUCT SEARCH
        ===================================== */

        .product-search {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            padding: 16px 22px;
            border-bottom: 1px solid #e5ded9;
            background: #fffdfc;
        }

        .search-input-wrapper {
            position: relative;
            flex: 1;
            min-width: 220px;
        }

        .search-input-wrapper i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #9a8b83;
            font-size: 14px;
        }

        .search-input {
            width: 100%;
            height: 42px;
            padding: 0 14px 0 40px;
            border: 1px solid #e5ded9;
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: #45362e;
            font-size: 13px;
            transition: .2s ease;
        }

        .search-input:focus {
            border-color: #941919;
            box-shadow: 0 0 0 3px rgba(148, 25, 25, .08);
        }

        .btn-search {
            height: 42px;
            padding: 0 17px;
            border: none;
            border-radius: 8px;
            background: #941919;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-search:hover {
            background: #b52d2d;
        }

        .btn-reset-search {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 42px;
            padding: 0 15px;
            border: 1px solid #e5ded9;
            border-radius: 8px;
            background: #fff;
            color: #6b5b52;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s ease;
        }

        .btn-reset-search:hover {
            background: #f8efed;
        }

        .search-result-info {
            padding: 12px 22px 0;
            color: #8a7d75;
            font-size: 12px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .product-table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
            background: #fff;
        }

        .product-table thead {
            background: #f8efed;
        }

        .product-table th {
            padding: 15px 18px;
            border: 1px solid #e5d8d3;
            color: #5b4038;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .product-table td {
            padding: 16px 18px;
            border: 1px solid #e8e1dc;
            color: #51443d;
            font-size: 13px;
            vertical-align: middle;
        }

        .product-table tbody tr:nth-child(even) {
            background: #fffdfc;
        }

        .product-table tbody tr:hover {
            background: #fff2ee;
        }

        .product-name {
            color: #342820;
            font-size: 13px;
            font-weight: 700;
        }

        .product-id {
            margin-top: 5px;
            color: #8a7d75;
            font-size: 12px;
        }

        .product-image {
            width: 58px;
            height: 58px;
            border-radius: 9px;
            border: 1px solid #eee3dd;
            object-fit: cover;
            flex-shrink: 0;
        }

        .product-placeholder {
            width: 58px;
            height: 58px;
            border-radius: 9px;
            background: #f8e9e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            flex-shrink: 0;
        }

        /* =====================================
           CATEGORY
        ===================================== */

        .category-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #fbe8e7;
            color: #a92820;
            font-size: 11px;
            font-weight: 700;
        }

        /* =====================================
           STOCK
        ===================================== */

        .stock-available {
            color: #198754;
            font-weight: 700;
        }

        .stock-empty {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #fde5e5;
            color: #b42318;
            font-size: 11px;
            font-weight: 700;
        }

        /* =====================================
           VARIANTS
        ===================================== */

        .variant-list {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .variant-item {
            color: #62544d;
            font-size: 12px;
            line-height: 1.5;
        }

        .variant-name {
            font-weight: 600;
            color: #45362e;
        }

        .no-variant {
            color: #999;
            font-size: 12px;
        }

        /* =====================================
           ACTION BUTTONS
        ===================================== */

        .action-group {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 12px;
            border-radius: 7px;
            border: none;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .action-btn:hover {
            opacity: .8;
            transform: translateY(-1px);
        }

        .btn-view {
            background: #e2edff;
            color: #2458a6;
        }

        .btn-edit {
            background: #fff1d6;
            color: #a76516;
        }

        .btn-delete {
            background: #fde5e5;
            color: #a92820;
        }

        /* =====================================
           EMPTY DATA
        ===================================== */

        .empty-state {
            padding: 55px 20px;
            text-align: center;
        }

        .empty-state .icon {
            margin-bottom: 14px;
            color: #a92820;
            font-size: 42px;
        }

        .empty-state h3 {
            color: #45362e;
            font-size: 16px;
            font-weight: 700;
        }

        .empty-state p {
            margin-top: 7px;
            color: #8a7d75;
            font-size: 13px;
        }

        /* =====================================
           FOOTER
        ===================================== */

        .footer {
            padding: 22px 0;
            text-align: center;
            color: #95877f;
            font-size: 11px;
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 900px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                width: calc(100% - 220px);
            }

            .content {
                padding: 22px 18px;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .sidebar-bottom {
                margin-top: 0;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .topbar {
                padding: 12px 18px;
            }

            .content {
                padding: 20px 14px;
            }
        }

        aside.sidebar,
        aside.sidebar *,
        aside.sidebar *::before,
        aside.sidebar *::after {
            box-sizing: border-box;
            transition: none !important;
            animation: none !important;
        }

        aside.sidebar > .brand,
        aside.sidebar > .sidebar-brand {
            height: 76px !important;
            min-height: 76px !important;
            max-height: 76px !important;
            padding: 15px 22px !important;
            gap: 12px !important;
            flex-shrink: 0;
        }

        aside.sidebar .brand-icon {
            width: 42px !important;
            height: 42px !important;
            flex: 0 0 42px;
        }

        aside.sidebar .brand-icon i {
            width: 20px !important;
            height: 20px !important;
            font-size: 19px !important;
            line-height: 20px !important;
            color: #ffffff !important;
            opacity: 1 !important;
            visibility: visible !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        aside.sidebar .brand h1,
        aside.sidebar .brand h2,
        aside.sidebar .brand-name {
            margin: 0 !important;
            padding: 0 !important;
            font-size: 19px !important;
            font-weight: 700 !important;
            line-height: 22px !important;
        }

        aside.sidebar .brand p,
        aside.sidebar .brand-subtitle {
            margin: 4px 0 0 !important;
            padding: 0 !important;
            font-size: 10px !important;
            line-height: 12px !important;
        }

        aside.sidebar nav,
        aside.sidebar .sidebar-menu {
            flex: 1 1 auto !important;
            min-height: 0 !important;
            padding: 24px 12px !important;
            overflow-x: hidden;
            overflow-y: auto;
        }

        aside.sidebar .menu-title {
            height: 14px !important;
            margin: 0 13px 14px !important;
            font-size: 10px !important;
            line-height: 14px !important;
        }

        aside.sidebar .menu-list {
            display: flex !important;
            flex-direction: column !important;
            gap: 6px !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        aside.sidebar .menu-list > li {
            height: 44px !important;
            min-height: 44px !important;
            max-height: 44px !important;
            margin: 0 !important;
            padding: 0 !important;
            flex-shrink: 0;
        }

        aside.sidebar nav a {
            height: 44px !important;
            min-height: 44px !important;
            max-height: 44px !important;
            margin: 0 !important;
            padding: 0 14px !important;
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            line-height: 44px !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            border-radius: 9px !important;
            white-space: nowrap !important;
        }

        aside.sidebar nav a:hover,
        aside.sidebar nav a.active,
        aside.sidebar nav a.active:hover {
            background: rgba(255, 255, 255, .18) !important;
            border: 0 !important;
            box-shadow: none !important;
            color: #ffffff !important;
            transform: none !important;
        }

        aside.sidebar nav a + a {
            margin-top: 6px !important;
        }

        aside.sidebar .menu-icon,
        aside.sidebar nav a i {
            width: 20px !important;
            min-width: 20px !important;
            max-width: 20px !important;
            height: 20px !important;
            min-height: 20px !important;
            max-height: 20px !important;
            margin: 0 !important;
            padding: 0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 16px !important;
            line-height: 20px !important;
            color: #ffffff !important;
            opacity: 1 !important;
            visibility: visible !important;
            text-align: center;
            flex-shrink: 0;
        }

        aside.sidebar .sidebar-bottom {
            padding: 18px 14px !important;
            margin: auto 0 0 !important;
            flex-shrink: 0;
        }

        aside.sidebar .admin-profile {
            min-height: 38px !important;
            gap: 10px !important;
            padding: 0 7px !important;
            margin: 0 0 14px !important;
        }

        aside.sidebar .admin-info,
        aside.sidebar .profile-info {
            min-width: 0 !important;
        }

        aside.sidebar .admin-info strong,
        aside.sidebar .profile-info strong {
            display: block !important;
            margin: 0 !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            line-height: 14px !important;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        aside.sidebar .admin-info span,
        aside.sidebar .profile-info span {
            display: block !important;
            margin: 4px 0 0 !important;
            font-size: 10px !important;
            line-height: 12px !important;
        }

        aside.sidebar .admin-avatar,
        aside.sidebar .profile-avatar {
            width: 38px !important;
            min-width: 38px !important;
            max-width: 38px !important;
            height: 38px !important;
            min-height: 38px !important;
            max-height: 38px !important;
            padding: 0 !important;
            flex-shrink: 0;
        }

        aside.sidebar .admin-avatar i,
        aside.sidebar .profile-avatar i {
            width: 18px !important;
            height: 18px !important;
            font-size: 16px !important;
            line-height: 18px !important;
            color: #ffffff !important;
            opacity: 1 !important;
            visibility: visible !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        aside.sidebar .logout-button {
            width: 100% !important;
            height: 40px !important;
            min-height: 40px !important;
            max-height: 40px !important;
            margin: 0 !important;
            padding: 0 12px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
        }

        aside.sidebar .logout-button i {
            width: 16px !important;
            height: 16px !important;
            font-size: 15px !important;
            line-height: 16px !important;
            color: #941919 !important;
            opacity: 1 !important;
            visibility: visible !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        @media (min-width: 701px) {
            aside.sidebar {
                width: 265px !important;
                min-width: 265px !important;
                max-width: 265px !important;
            }

            aside.sidebar ~ .main {
                width: calc(100% - 265px) !important;
                margin-left: 265px !important;
            }

            aside.sidebar > .brand,
            aside.sidebar > .sidebar-brand {
                height: 76px !important;
                min-height: 76px !important;
                max-height: 76px !important;
                padding: 15px 22px !important;
                margin: 0 !important;
                gap: 12px !important;
                flex-shrink: 0;
            }

            aside.sidebar .brand-icon {
                width: 42px !important;
                height: 42px !important;
                flex: 0 0 42px;
                padding: 0 !important;
            }

            aside.sidebar .brand-icon i {
                width: 20px !important;
                height: 20px !important;
                font-size: 19px !important;
                line-height: 20px !important;
                color: #ffffff !important;
                opacity: 1 !important;
                visibility: visible !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
            }

            aside.sidebar nav,
            aside.sidebar .sidebar-menu {
                flex: 1 1 auto !important;
                min-height: 0 !important;
                padding: 24px 12px !important;
                overflow-x: hidden;
                overflow-y: auto;
            }

            aside.sidebar .menu-title {
                height: 14px !important;
                margin: 0 13px 14px !important;
                font-size: 10px !important;
                line-height: 14px !important;
            }

            aside.sidebar .menu-list {
                display: flex !important;
                flex-direction: column !important;
                gap: 6px !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            aside.sidebar .menu-list > li {
                height: 44px !important;
                min-height: 44px !important;
                max-height: 44px !important;
                margin: 0 !important;
                padding: 0 !important;
                flex-shrink: 0;
            }

            aside.sidebar nav a {
                height: 44px !important;
                min-height: 44px !important;
                max-height: 44px !important;
                margin: 0 !important;
                padding: 0 14px !important;
                display: flex !important;
                align-items: center !important;
                gap: 12px !important;
                line-height: 44px !important;
                font-size: 12px !important;
                font-weight: 600 !important;
                border-radius: 9px !important;
                white-space: nowrap !important;
            }

            aside.sidebar nav a + a {
                margin-top: 6px !important;
            }

            aside.sidebar .menu-icon,
            aside.sidebar nav a i {
                width: 20px !important;
                min-width: 20px !important;
                max-width: 20px !important;
                height: 20px !important;
                min-height: 20px !important;
                max-height: 20px !important;
                margin: 0 !important;
                padding: 0 !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                font-size: 16px !important;
                line-height: 20px !important;
                text-align: center;
                color: #ffffff !important;
                opacity: 1 !important;
                visibility: visible !important;
                flex-shrink: 0;
            }

            aside.sidebar .sidebar-bottom {
                padding: 18px 14px !important;
                margin: auto 0 0 !important;
                flex-shrink: 0;
            }

            aside.sidebar .admin-profile {
                min-height: 38px !important;
                gap: 10px !important;
                padding: 0 7px !important;
                margin: 0 0 14px !important;
            }

            aside.sidebar .admin-avatar,
            aside.sidebar .profile-avatar {
                width: 38px !important;
                min-width: 38px !important;
                max-width: 38px !important;
                height: 38px !important;
                min-height: 38px !important;
                max-height: 38px !important;
                padding: 0 !important;
                flex-shrink: 0;
            }

            aside.sidebar .admin-avatar i,
            aside.sidebar .profile-avatar i {
                width: 18px !important;
                height: 18px !important;
                font-size: 16px !important;
                line-height: 18px !important;
                color: #ffffff !important;
                opacity: 1 !important;
                visibility: visible !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
            }

            aside.sidebar .logout-button {
                width: 100% !important;
                height: 40px !important;
                min-height: 40px !important;
                max-height: 40px !important;
                margin: 0 !important;
                padding: 0 12px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 8px !important;
            }

            aside.sidebar .logout-button i {
                width: 16px !important;
                height: 16px !important;
                font-size: 15px !important;
                line-height: 16px !important;
                color: #941919 !important;
                opacity: 1 !important;
                visibility: visible !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
        }
    </style>
</head>

<body>

    <div class="min-h-screen">

        {{-- =====================================
             SIDEBAR ADMIN
        ====================================== --}}

        <aside class="sidebar">

            <div class="brand">

                <div class="brand-icon">
                    <i class="fa-solid fa-pizza-slice"></i>
                </div>

                <div>
                    <div class="brand-name">PizzaMozza</div>
                    <div class="brand-subtitle">Admin Dashboard</div>
                </div>

            </div>


            <nav class="sidebar-menu">

                <div class="menu-title">
                    Main Menu
                </div>

                <ul class="menu-list">

                    {{-- DASHBOARD --}}
                    <li class="menu-item">

                        <a href="{{ route('admin.dashboard') }}"
                            class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                            <span class="menu-icon">
                                <i class="bi bi-grid-1x2"></i>
                            </span>

                            <span>Dashboard</span>

                        </a>

                    </li>


                    {{-- DATA KARYAWAN --}}
                    <li class="menu-item">

                        <a href="{{ route('admin.employees.index') }}"
                            class="menu-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">

                            <span class="menu-icon">
                                <i class="bi bi-people"></i>
                            </span>

                            <span>Data Karyawan</span>

                        </a>

                    </li>


                    {{-- DATA PELANGGAN --}}
                    <li class="menu-item">

                        <a href="{{ route('admin.customers.index') }}"
                            class="menu-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">

                            <span class="menu-icon">
                                <i class="bi bi-people"></i>
                            </span>

                            <span>Data Pelanggan</span>

                        </a>

                    </li>


                    {{-- DATA PRODUK --}}
                    <li class="menu-item">

                        <a href="{{ route('admin.products.index') }}"
                            class="menu-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">

                            <span class="menu-icon">
                                <i class="bi bi-box-seam"></i>
                            </span>

                            <span>Data Produk</span>

                        </a>

                    </li>


                    {{-- PESANAN --}}
                    <li class="menu-item">

                        <a href="{{ route('admin.orders.index') }}"
                            class="menu-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">

                            <span class="menu-icon">
                                <i class="bi bi-receipt"></i>
                            </span>

                            <span>Pesanan</span>

                        </a>

                    </li>


                    {{-- LAPORAN PENJUALAN --}}
                    <li class="menu-item">

                        <a href="{{ route('admin.sales-report.index') }}"
                            class="menu-link {{ request()->routeIs('admin.sales-report.*') ? 'active' : '' }}">

                            <span class="menu-icon">
                                <i class="bi bi-bar-chart-line"></i>
                            </span>

                            <span>Laporan Penjualan</span>

                        </a>

                    </li>


                    {{-- BEST SELLER --}}
                    <li class="menu-item">

                        <a href="{{ route('admin.best-seller.index') }}"
                            class="menu-link {{ request()->routeIs('admin.best-seller.*') ? 'active' : '' }}">

                            <span class="menu-icon">
                                <i class="bi bi-trophy"></i>
                            </span>

                            <span>Best Seller</span>

                        </a>

                    </li>

                </ul>

            </nav>


            {{-- PROFIL ADMIN --}}
            <div class="sidebar-bottom">

                <div class="admin-profile">

                    <div class="profile-avatar">
                        <i class="bi bi-person"></i>
                    </div>

                    <div class="profile-info">

                        <strong>
                            {{ auth()->user()->name ?? 'Admin PizzaMozza' }}
                        </strong>

                        <span>PizzaMozza</span>

                    </div>

                </div>


                <form id="logoutForm"
                    action="{{ route('logout') }}"
                    method="POST">

                    @csrf

                    <button type="button"
                        class="logout-button"
                        onclick="openLogoutModal()">

                        <i class="bi bi-box-arrow-right"></i>
                        Keluar

                    </button>

                </form>

            </div>

        </aside>


        {{-- =====================================
             MAIN CONTENT
        ====================================== --}}

        <main class="main">

            {{-- TOPBAR --}}
            <header class="topbar">

                <div class="topbar-admin">

                    <div class="topbar-info">

                        <strong>
                            {{ auth()->user()->name ?? 'Admin PizzaMozza' }}
                        </strong>

                        <span>Administrator</span>

                    </div>

                    <div class="topbar-avatar">
                        <i class="bi bi-person"></i>
                    </div>

                </div>

            </header>


            <section class="content">

                {{-- PAGE HEADER --}}
                <div class="page-header">

                    <div>

                        <h1 class="page-title">
                            Data Produk
                        </h1>

                        <p class="page-description">
                            Kelola produk dan varian PizzaMozza.
                        </p>

                    </div>


                    <a href="{{ route('admin.products.create') }}"
                        class="btn-add">

                        <i class="bi bi-plus-lg"></i>
                        Tambah Produk

                    </a>

                </div>


                {{-- PESAN SUKSES --}}
                @if(session('success'))

                    <div class="alert-success">
                        <i class="bi bi-check-circle"></i>
                        {{ session('success') }}
                    </div>

                @endif


                {{-- PESAN ERROR --}}
                @if(session('error'))

                    <div class="alert-error">
                        <i class="bi bi-exclamation-circle"></i>
                        {{ session('error') }}
                    </div>

                @endif


                {{-- =====================================
                     TABEL PRODUK
                ====================================== --}}

                <div class="table-card">

                    <div class="table-heading">

                        <h2>Daftar Produk</h2>

                        <p>
                            Berikut daftar produk yang tersedia di PizzaMozza.
                        </p>

                    </div>

                    {{-- FORM PENCARIAN PRODUK --}}
                    <form action="{{ route('admin.products.index') }}"
                        method="GET"
                        class="product-search">

                        <div class="search-input-wrapper">
                            <i class="bi bi-search"></i>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="search-input"
                                placeholder="Cari nama produk atau kategori..."
                                aria-label="Cari produk">
                        </div>

                        <button type="submit" class="btn-search">
                            <i class="bi bi-search"></i>
                            Cari
                        </button>

                        @if(request('search'))
                            <a href="{{ route('admin.products.index') }}"
                                class="btn-reset-search">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                Reset
                            </a>
                        @endif
                    </form>

                    @if(request('search'))
                        <div class="search-result-info">
                            Hasil pencarian untuk:
                            <strong>{{ request('search') }}</strong>
                            — ditemukan {{ $products->count() }} produk.
                        </div>
                    @endif

                    <div class="table-wrapper">

                        <table class="product-table">

                            <thead>

                                <tr>

                                    <th>Produk</th>

                                    <th>Kategori</th>

                                    <th>Harga</th>

                                    <th>Stok</th>

                                    <th>Varian</th>

                                    <th style="text-align: center;">
                                        Aksi
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($products as $product)

                                    <tr>

                                        {{-- PRODUK --}}
                                        <td>

                                            <div class="flex items-center gap-4">

                                                @if($product->image)

                                                    <img
                                                        src="{{ asset('image/' . $product->image) }}"
                                                        alt="{{ $product->name }}"
                                                        class="product-image"
                                                    >

                                                @else

                                                    <div class="product-placeholder">
                                                        <i class="fa-solid fa-pizza-slice"></i>
                                                    </div>

                                                @endif


                                                <div>

                                                    <p class="product-name">
                                                        {{ $product->name }}
                                                    </p>

                                                    <p class="product-id">
                                                        ID Produk: {{ $product->id }}
                                                    </p>

                                                </div>

                                            </div>

                                        </td>


                                        {{-- KATEGORI --}}
                                        <td>

                                            <span class="category-badge">
                                                {{ ucfirst($product->category) }}
                                            </span>

                                        </td>


                                        {{-- HARGA --}}
                                        <td>

                                            <span class="font-semibold text-gray-700">

                                                Rp {{ number_format($product->price, 0, ',', '.') }}

                                            </span>

                                        </td>


                                        {{-- STOK --}}
                                        <td>

                                            @if($product->stock > 0)

                                                <span class="stock-available">
                                                    {{ $product->stock }}
                                                </span>

                                            @else

                                                <span class="stock-empty">
                                                    Habis
                                                </span>

                                            @endif

                                        </td>


                                        {{-- VARIAN --}}
                                        <td>

                                            @if($product->variants->count() > 0)

                                                <div class="variant-list">

                                                    @foreach($product->variants as $variant)

                                                        <div class="variant-item">

                                                            <span class="variant-name">
                                                                {{ $variant->name }}
                                                            </span>

                                                            <span class="text-gray-400">
                                                                —
                                                            </span>

                                                            Rp {{ number_format($variant->price, 0, ',', '.') }}

                                                        </div>

                                                    @endforeach

                                                </div>

                                            @else

                                                <span class="no-variant">
                                                    Tidak ada varian
                                                </span>

                                            @endif

                                        </td>


                                        {{-- AKSI --}}
                                        <td>

                                            <div class="action-group">

                                                {{-- LIHAT --}}
                                                <a
                                                    href="{{ route('admin.products.show', $product) }}"
                                                    class="action-btn btn-view">

                                                    <i class="bi bi-eye"></i>
                                                    Lihat

                                                </a>


                                                {{-- EDIT --}}
                                                <a
                                                    href="{{ route('admin.products.edit', $product) }}"
                                                    class="action-btn btn-edit">

                                                    <i class="bi bi-pencil-square"></i>
                                                    Edit

                                                </a>


                                                {{-- HAPUS --}}
                                                <form
                                                    action="{{ route('admin.products.destroy', $product) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="action-btn btn-delete">

                                                        <i class="bi bi-trash"></i>
                                                        Hapus

                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="6">

                                            <div class="empty-state">

                                                <div class="icon">
                                                    <i class="fa-solid fa-pizza-slice"></i>
                                                </div>

                                                @if(request('search'))
                                                    <h3>Produk Tidak Ditemukan</h3>

                                                    <p>
                                                        Tidak ada produk yang cocok dengan pencarian
                                                        "{{ request('search') }}".
                                                    </p>

                                                    <a href="{{ route('admin.products.index') }}"
                                                        class="btn-reset-search mt-5">
                                                        <i class="bi bi-arrow-counterclockwise"></i>
                                                        Tampilkan Semua Produk
                                                    </a>
                                                @else
                                                    <h3>Belum Ada Produk</h3>

                                                    <p>
                                                        Silakan tambahkan produk baru ke PizzaMozza.
                                                    </p>

                                                    <a href="{{ route('admin.products.create') }}"
                                                        class="btn-add mt-5">

                                                        <i class="bi bi-plus-lg"></i>
                                                        Tambah Produk

                                                    </a>
                                                @endif

                                            </div>

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>


                {{-- FOOTER --}}
                <footer class="footer">

                    © {{ date('Y') }} PizzaMozza.
                    All rights reserved.

                </footer>

            </section>

        </main>

    </div>


    {{-- =====================================
         MODAL LOGOUT
    ====================================== --}}

   <div id="logoutModal"
    class="fixed inset-0 z-9999 hidden items-center justify-center bg-black/50 p-5">
        <div class="w-full max-w-sm rounded-2xl bg-white p-7 text-center shadow-2xl">

            <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-red-100 text-2xl text-red-800">

                <i class="bi bi-box-arrow-right"></i>

            </div>

            <h3 class="text-xl font-bold text-gray-800">
                Keluar dari Akun?
            </h3>

            <p class="mt-3 text-sm leading-relaxed text-gray-500">
                Apakah kamu yakin ingin keluar dari dashboard admin PizzaMozza?
            </p>

            <div class="mt-6 flex gap-3">

                <button type="button"
                    onclick="closeLogoutModal()"
                    class="flex-1 rounded-lg border border-gray-300 px-4 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-100">

                    Batal

                </button>

                <button type="button"
                    onclick="confirmLogout()"
                    class="flex-1 rounded-lg bg-[#941919] px-4 py-3 text-sm font-semibold text-white hover:bg-[#b52d2d]">

                    Ya, Keluar

                </button>

            </div>

        </div>

    </div>


    {{-- =====================================
         JAVASCRIPT
    ====================================== --}}

    <script>

        function openLogoutModal() {

            const modal = document.getElementById('logoutModal');

            modal.classList.remove('hidden');
            modal.classList.add('flex');

        }


        function closeLogoutModal() {

            const modal = document.getElementById('logoutModal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');

        }


        function confirmLogout() {

            document.getElementById('logoutForm').submit();

        }


        document.getElementById('logoutModal').addEventListener('click', function(event) {

            if (event.target === this) {
                closeLogoutModal();
            }

        });


        document.addEventListener('keydown', function(event) {

            if (event.key === 'Escape') {
                closeLogoutModal();
            }

        });

    </script>

</body>

</html>