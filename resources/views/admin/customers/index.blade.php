<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Master Data Pelanggan - PizzaMozza</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f7f5f2;
            color: #3d3029;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* =====================================
           SIDEBAR ADMIN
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
            gap: 11px;
            border-bottom: 1px solid rgba(255, 255, 255, .15);
            flex-shrink: 0;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #b52d2d;
            color: #fff;
            font-size: 20px;
        }

        .brand-content h1 {
            color: #fff;
            font-size: 23px;
            font-weight: 700;
            line-height: 1.1;
        }

        .brand-content p {
            margin-top: 4px;
            color: #f5dede;
            font-size: 11px;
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
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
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
            align-items: center;
            justify-content: center;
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
            flex-shrink: 0;
            border-radius: 50%;
            background: #b52d2d;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 17px;
        }

        .profile-info {
            min-width: 0;
        }

        .profile-info strong {
            display: block;
            color: #fff;
            font-size: 12px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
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
            border: 1px solid rgba(255, 255, 255, .4);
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
            color: #941919;
        }

        /* =====================================
           MAIN CONTENT
        ===================================== */

        .main {
            margin-left: 265px;
            width: calc(100% - 265px);
            min-height: 100vh;
        }

        /* =====================================
           TOPBAR
        ===================================== */

        .topbar {
            min-height: 72px;
            padding: 12px 34px;
            background: #fff;
            border-bottom: 1px solid #e8e8e8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .topbar-title {
            font-size: 13px;
            color: #777;
        }

        .topbar-admin {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-admin-info {
            text-align: right;
        }

        .topbar-admin-info strong {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #333;
        }

        .topbar-admin-info span {
            display: block;
            margin-top: 3px;
            font-size: 10px;
            color: #999;
        }

        .topbar-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff0f4;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #941919;
            font-size: 16px;
        }

        /* =====================================
           CONTENT
        ===================================== */

        .content {
            padding: 30px 35px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .page-title {
            font-size: 25px;
            font-weight: 700;
            color: #3b2b23;
        }

        .breadcrumb {
            font-size: 13px;
            color: #8a7d75;
            margin-bottom: 25px;
        }

        .breadcrumb span {
            color: #a92820;
        }

        /* =====================================
           BUTTON
        ===================================== */

        .btn-primary {
            border: none;
            background: #a92820;
            color: #fff;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: .2s ease;
        }

        .btn-primary:hover {
            background: #8d201a;
        }

        /* =====================================
           FILTER PELANGGAN
        ===================================== */

        .filter-box {
            background: #fff;
            border: 1px solid #eee5e0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
        }

        .filter-form {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .search-wrapper {
            flex: 1;
        }

        .search-wrapper input,
        .filter-form select {
            width: 100%;
            height: 42px;
            border: 1px solid #ddd3ce;
            border-radius: 7px;
            padding: 0 13px;
            outline: none;
            font-size: 13px;
            background: #fff;
        }

        .search-wrapper input:focus,
        .filter-form select:focus {
            border-color: #a92820;
        }

        .status-filter {
            width: 170px;
        }

        .btn-search {
            height: 42px;
            padding: 0 20px;
            border: none;
            border-radius: 7px;
            background: #a92820;
            color: #fff;
            cursor: pointer;
            font-weight: 600;
            transition: .2s ease;
        }

        .btn-search:hover {
            background: #8d201a;
        }

        /* =====================================
           TABEL PELANGGAN
        ===================================== */

        .table-card {
            background: #fff;
            border: 1px solid #e1d8d3;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(61, 48, 41, .05);
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        thead {
            background: #faf7f4;
        }

        th {
            text-align: left;
            padding: 15px 14px;
            font-size: 12px;
            color: #75675f;
            font-weight: 700;
            border: 1px solid #e3d9d3;
            white-space: nowrap;
        }

        td {
            padding: 15px 14px;
            font-size: 13px;
            border: 1px solid #e8e1dc;
            vertical-align: middle;
            background: #fff;
        }

        tbody tr:nth-child(even) td {
            background: #fffdfc;
        }

        tbody tr:hover td {
            background: #fff2ee;
        }

        .customer-name {
            font-weight: 600;
            color: #3b2b23;
        }

        .email {
            color: #71655e;
        }

        .address {
            max-width: 190px;
            color: #71655e;
            line-height: 1.4;
        }

        /* =====================================
           STATUS PELANGGAN
        ===================================== */

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-active {
            background: #e5f6ea;
            color: #23733a;
        }

        .status-inactive {
            background: #f5e5e3;
            color: #a92820;
        }

        /* =====================================
           TOMBOL AKSI
        ===================================== */

        .actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .action-btn {
            width: 31px;
            height: 31px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: .2s ease;
        }

        .btn-detail {
            background: #eee9e5;
            color: #5b4b42;
        }

        .btn-edit {
            background: #fff1df;
            color: #a76516;
        }

        .btn-delete {
            background: #fae5e3;
            color: #a92820;
        }

        .action-btn:hover {
            opacity: .75;
            transform: translateY(-1px);
        }

        /* =====================================
           DATA KOSONG
        ===================================== */

        .empty {
            text-align: center;
            padding: 50px 20px;
            color: #8d817a;
        }

        .empty-icon {
            font-size: 42px;
            margin-bottom: 10px;
        }

        /* =====================================
           PAGINATION
        ===================================== */

        .pagination-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 20px;
            gap: 15px;
        }

        .pagination-info {
            color: #82766f;
            font-size: 12px;
        }

        .pagination {
            display: flex;
            gap: 5px;
        }

        .pagination a,
        .pagination span {
            min-width: 32px;
            height: 32px;
            padding: 0 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #ddd5d0;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            color: #5d514a;
            background: #fff;
        }

        .pagination .active {
            background: #a92820;
            color: #fff;
            border-color: #a92820;
        }

        .pagination .disabled {
            opacity: .45;
        }

        /* =====================================
           ALERT
        ===================================== */

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            background: #e5f6ea;
            color: #23733a;
        }

        .alert-error {
            background: #fae5e3;
            color: #a92820;
        }

        /* =====================================
           MODAL
        ===================================== */

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            inset: 0;
            background: rgba(40, 25, 18, .55);
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal.show {
            display: flex;
        }

        .modal-box {
            width: 100%;
            max-width: 560px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, .2);
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 24px;
            border-bottom: 1px solid #eee6e1;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 700;
            color: #3b2b23;
        }

        .close {
            border: none;
            background: none;
            font-size: 24px;
            color: #8a7d75;
            cursor: pointer;
        }

        .modal-body {
            padding: 24px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            color: #4c3e36;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            border: 1px solid #ddd3ce;
            border-radius: 7px;
            padding: 11px 12px;
            outline: none;
            font-size: 13px;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 85px;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #a92820;
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .modal-footer {
            padding: 15px 24px 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-secondary {
            border: 1px solid #ddd3ce;
            background: #fff;
            color: #5d514a;
            padding: 10px 17px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
        }

        /* =====================================
           DETAIL PELANGGAN
        ===================================== */

        .profile-detail {
            text-align: center;
            margin-bottom: 25px;
        }

        .profile-detail .profile-avatar {
            width: 75px;
            height: 75px;
            background: #f2e4dc;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            font-size: 30px;
            color: #a92820;
        }

        .profile-name {
            margin-top: 12px;
            font-size: 19px;
            font-weight: 700;
        }

        .profile-email {
            margin-top: 5px;
            color: #8a7d75;
            font-size: 13px;
        }

        .detail-list {
            border-top: 1px solid #eee6e1;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 13px 0;
            border-bottom: 1px solid #f1ece8;
            font-size: 13px;
            gap: 20px;
        }

        .detail-label {
            color: #8a7d75;
        }

        .detail-value {
            font-weight: 600;
            text-align: right;
        }

        /* =====================================
           MODAL LOGOUT
        ===================================== */

        .logout-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(35, 15, 15, .55);
        }

        .logout-modal.show {
            display: flex;
        }

        .logout-dialog {
            width: 100%;
            max-width: 380px;
            padding: 30px 25px;
            text-align: center;
            background: #fffaf3;
            border: 1px solid #f0e1d5;
            border-radius: 18px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, .2);
            animation: popupFadeIn .2s ease;
        }

        .logout-modal-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #f8e5e2;
            color: #941919;
            font-size: 28px;
        }

        .logout-dialog h3 {
            margin-bottom: 10px;
            color: #34241f;
            font-size: 21px;
        }

        .logout-dialog p {
            margin-bottom: 24px;
            color: #81716a;
            font-size: 13px;
            line-height: 1.6;
        }

        .logout-modal-actions {
            display: flex;
            gap: 10px;
        }

        .logout-modal-actions button {
            flex: 1;
            min-height: 42px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .cancel-logout {
            border: 1px solid #e5d4c9;
            background: #fff;
            color: #59453d;
        }

        .cancel-logout:hover {
            background: #f5ebe3;
        }

        .confirm-logout {
            border: none;
            background: #941919;
            color: #fff;
        }

        .confirm-logout:hover {
            background: #b52d2d;
        }

        @keyframes popupFadeIn {
            from {
                opacity: 0;
                transform: translateY(10px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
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
                padding: 20px;
            }

            .filter-form {
                flex-wrap: wrap;
            }

            .search-wrapper {
                min-width: 100%;
            }

            .status-filter {
                flex: 1;
            }

            .table-card {
                overflow-x: auto;
            }

            table {
                min-width: 950px;
            }
        }

        @media (max-width: 600px) {
            .layout {
                display: block;
            }

            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                bottom: auto;
            }

            .sidebar-menu {
                padding: 15px;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .sidebar-bottom {
                margin-top: 0;
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 20px 15px;
            }

            .page-header {
                align-items: flex-start;
                gap: 12px;
                flex-direction: column;
            }

            .pagination-area {
                align-items: flex-start;
                flex-direction: column;
            }

            .form-row {
                flex-direction: column;
                gap: 0;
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

<div class="layout">

    {{-- =====================================
         SIDEBAR ADMIN
    ====================================== --}}

    <aside class="sidebar">

        {{-- BRAND --}}
        <div class="brand">

            <div class="brand-icon">
                <i class="fa-solid fa-pizza-slice"></i>
            </div>

            <div class="brand-content">
                <h1>PizzaMozza</h1>
                <p>Admin Dashboard</p>
            </div>

        </div>

        {{-- MENU --}}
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

            </ul>

        </nav>

        {{-- SIDEBAR BOTTOM --}}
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

            <form id="logoutForm" action="{{ route('logout') }}" method="POST">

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

            <div class="topbar-title"></div>

            <div class="topbar-admin">

                <div class="topbar-admin-info">

                    <strong>
                        {{ auth()->user()->name ?? 'Pengguna PizzaMozza' }}
                    </strong>

                    <span>
                        {{ auth()->user()->role === 'admin' ? 'Administrator' : 'Karyawan' }}
                    </span>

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
                        Master Data Pelanggan
                    </h1>
                </div>

                <button type="button"
                    class="btn-primary"
                    onclick="openModal('addModal')">

                    <i class="bi bi-plus-lg"></i>
                    Tambah Pelanggan

                </button>

            </div>


            {{-- BREADCRUMB --}}
            <div class="breadcrumb">

                Dashboard
                &nbsp;›&nbsp;
                Master Data
                &nbsp;›&nbsp;
                <span>Pelanggan</span>

            </div>


            {{-- ALERT SUCCESS --}}
            @if(session('success'))

                <div class="alert alert-success">
                    ✓ {{ session('success') }}
                </div>

            @endif


            {{-- ALERT ERROR --}}
            @if($errors->any())

                <div class="alert alert-error">

                    <strong>Data belum berhasil disimpan.</strong>

                    <ul style="margin-top: 8px; margin-left: 18px;">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- =====================================
                 FILTER PELANGGAN
            ====================================== --}}

            <div class="filter-box">

                <form method="GET"
                    action="{{ route('admin.customers.index') }}"
                    class="filter-form">

                    <div class="search-wrapper">

                        <input type="text"
                            name="search"
                            placeholder="Cari nama, email, atau no. HP..."
                            value="{{ request('search') }}">

                    </div>

                    <div class="status-filter">

                        <select name="status">

                            <option value="">
                                Semua
                            </option>

                            <option value="active"
                                {{ request('status') === 'active' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="inactive"
                                {{ request('status') === 'inactive' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>

                        </select>

                    </div>

                    <button type="submit" class="btn-search">
                        <i class="bi bi-search"></i>
                        Cari
                    </button>

                </form>

            </div>


            {{-- =====================================
                 TABEL DATA PELANGGAN
            ====================================== --}}

            <div class="table-card">

                @if($customers->count() > 0)

                    <div class="table-wrapper">

                        <table>

                            <thead>
                                <tr>
                                    <th width="50">No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>No. HP</th>
                                    <th>Alamat</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($customers as $customer)

                                    <tr>

                                        <td>
                                            {{ $customers->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <div class="customer-name">
                                                {{ $customer->name }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="email">
                                                {{ $customer->email }}
                                            </div>
                                        </td>

                                        <td>
                                            {{ $customer->no_hp ?? '-' }}
                                        </td>

                                        <td>
                                            <div class="address">
                                                {{ $customer->address ?? '-' }}
                                            </div>
                                        </td>

                                        <td>
                                            {{ $customer->created_at
                                                ? $customer->created_at->format('d-m-Y')
                                                : '-' }}
                                        </td>

                                        <td>

                                            @if($customer->status === 'active')

                                                <span class="status status-active">
                                                    Aktif
                                                </span>

                                            @else

                                                <span class="status status-inactive">
                                                    Tidak Aktif
                                                </span>

                                            @endif

                                        </td>

                                        <td>

                                            <div class="actions">

                                                {{-- DETAIL --}}
                                                <button type="button"
                                                    class="action-btn btn-detail"
                                                    title="Detail"
                                                    onclick="openModal('detailModal{{ $customer->id }}')">

                                                    <i class="bi bi-eye"></i>

                                                </button>


                                                {{-- EDIT --}}
                                                <button type="button"
                                                    class="action-btn btn-edit"
                                                    title="Edit"
                                                    onclick="openModal('editModal{{ $customer->id }}')">

                                                    <i class="bi bi-pencil-fill"></i>

                                                </button>


                                                {{-- DELETE --}}
                                                <form method="POST"
                                                    action="{{ route('admin.customers.destroy', $customer->id) }}"
                                                    onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="action-btn btn-delete"
                                                        title="Hapus">

                                                        <i class="bi bi-trash"></i>

                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>


                    {{-- PAGINATION --}}
                    <div class="pagination-area">

                        <div class="pagination-info">

                            Menampilkan
                            {{ $customers->firstItem() }}
                            -
                            {{ $customers->lastItem() }}
                            dari
                            {{ $customers->total() }}
                            pelanggan

                        </div>

                        <div class="pagination">

                            @if($customers->onFirstPage())

                                <span class="disabled">
                                    ‹
                                </span>

                            @else

                                <a href="{{ $customers->previousPageUrl() }}">
                                    ‹
                                </a>

                            @endif


                            @for(
                                $page = 1;
                                $page <= $customers->lastPage();
                                $page++
                            )

                                @if($page == $customers->currentPage())

                                    <span class="active">
                                        {{ $page }}
                                    </span>

                                @else

                                    <a href="{{ $customers->url($page) }}">
                                        {{ $page }}
                                    </a>

                                @endif

                            @endfor


                            @if($customers->hasMorePages())

                                <a href="{{ $customers->nextPageUrl() }}">
                                    ›
                                </a>

                            @else

                                <span class="disabled">
                                    ›
                                </span>

                            @endif

                        </div>

                    </div>

                @else

                    <div class="empty">

                        <div class="empty-icon">
                            <i class="bi bi-people"></i>
                        </div>

                        <h3>
                            Belum ada data pelanggan
                        </h3>

                        <p style="margin-top: 7px;">
                            Silakan tambahkan pelanggan baru.
                        </p>

                    </div>

                @endif

            </div>

        </section>

    </main>

</div>


{{-- =====================================
     MODAL TAMBAH PELANGGAN
====================================== --}}

<div class="modal"
    id="addModal"
    onclick="closeOutside(event, 'addModal')">

    <div class="modal-box">

        <div class="modal-header">

            <div class="modal-title">
                Tambah Pelanggan
            </div>

            <button type="button"
                class="close"
                onclick="closeModal('addModal')">

                ×

            </button>

        </div>


        <form method="POST"
            action="{{ route('admin.customers.store') }}">

            @csrf

            <div class="modal-body">

                <div class="form-group">

                    <label>Nama Lengkap</label>

                    <input type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required>

                </div>


                <div class="form-row">

                    <div class="form-group">

                        <label>Email</label>

                        <input type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required>

                    </div>

                    <div class="form-group">

                        <label>No. HP</label>

                        <input type="text"
                            name="no_hp"
                            value="{{ old('no_hp') }}"
                            required>

                    </div>

                </div>


                <div class="form-group">

                    <label>Alamat</label>

                    <textarea name="address" required>{{ old('address') }}</textarea>

                </div>


                <div class="form-row">

                    <div class="form-group">

                        <label>Password</label>

                        <input type="password"
                            name="password"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Konfirmasi Password</label>

                        <input type="password"
                            name="password_confirmation"
                            required>

                    </div>

                </div>


                <div class="form-group">

                    <label>Status</label>

                    <select name="status" required>

                        <option value="active">
                            Aktif
                        </option>

                        <option value="inactive">
                            Tidak Aktif
                        </option>

                    </select>

                </div>

            </div>


            <div class="modal-footer">

                <button type="button"
                    class="btn-secondary"
                    onclick="closeModal('addModal')">

                    Batal

                </button>

                <button type="submit" class="btn-primary">
                    Simpan Pelanggan
                </button>

            </div>

        </form>

    </div>

</div>


{{-- =====================================
     MODAL DETAIL DAN EDIT PELANGGAN
====================================== --}}

@foreach($customers as $customer)

    {{-- MODAL DETAIL --}}
    <div class="modal"
        id="detailModal{{ $customer->id }}"
        onclick="closeOutside(event, 'detailModal{{ $customer->id }}')">

        <div class="modal-box">

            <div class="modal-header">

                <div class="modal-title">
                    Detail Pelanggan
                </div>

                <button type="button"
                    class="close"
                    onclick="closeModal('detailModal{{ $customer->id }}')">

                    ×

                </button>

            </div>


            <div class="modal-body">

                <div class="profile-detail">

                    <div class="profile-avatar">
                        <i class="bi bi-person"></i>
                    </div>

                    <div class="profile-name">
                        {{ $customer->name }}
                    </div>

                    <div class="profile-email">
                        {{ $customer->email }}
                    </div>

                </div>


                <div class="detail-list">

                    <div class="detail-row">

                        <span class="detail-label">
                            No. HP
                        </span>

                        <span class="detail-value">
                            {{ $customer->no_hp ?? '-' }}
                        </span>

                    </div>


                    <div class="detail-row">

                        <span class="detail-label">
                            Alamat
                        </span>

                        <span class="detail-value">
                            {{ $customer->address ?? '-' }}
                        </span>

                    </div>


                    <div class="detail-row">

                        <span class="detail-label">
                            Tanggal Daftar
                        </span>

                        <span class="detail-value">
                            {{ $customer->created_at
                                ? $customer->created_at->format('d-m-Y')
                                : '-' }}
                        </span>

                    </div>


                    <div class="detail-row">

                        <span class="detail-label">
                            Status
                        </span>

                        <span class="detail-value">

                            @if($customer->status === 'active')

                                <span class="status status-active">
                                    Aktif
                                </span>

                            @else

                                <span class="status status-inactive">
                                    Tidak Aktif
                                </span>

                            @endif

                        </span>

                    </div>

                </div>

            </div>


            <div class="modal-footer">

                <button type="button"
                    class="btn-secondary"
                    onclick="closeModal('detailModal{{ $customer->id }}')">

                    Tutup

                </button>

            </div>

        </div>

    </div>


    {{-- MODAL EDIT --}}
    <div class="modal"
        id="editModal{{ $customer->id }}"
        onclick="closeOutside(event, 'editModal{{ $customer->id }}')">

        <div class="modal-box">

            <div class="modal-header">

                <div class="modal-title">
                    Edit Pelanggan
                </div>

                <button type="button"
                    class="close"
                    onclick="closeModal('editModal{{ $customer->id }}')">

                    ×

                </button>

            </div>


            <form method="POST"
                action="{{ route('admin.customers.update', $customer->id) }}">

                @csrf
                @method('PUT')

                <div class="modal-body">

                    <div class="form-group">

                        <label>Nama Lengkap</label>

                        <input type="text"
                            name="name"
                            value="{{ $customer->name }}"
                            required>

                    </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label>Email</label>

                            <input type="email"
                                name="email"
                                value="{{ $customer->email }}"
                                required>

                        </div>

                        <div class="form-group">

                            <label>No. HP</label>

                            <input type="text"
                                name="no_hp"
                                value="{{ $customer->no_hp }}"
                                required>

                        </div>

                    </div>


                    <div class="form-group">

                        <label>Alamat</label>

                        <textarea name="address" required>{{ $customer->address }}</textarea>

                    </div>


                    <div class="form-group">

                        <label>
                            Password Baru
                            <small style="font-weight: normal; color: #999;">
                                (kosongkan jika tidak ingin mengubah)
                            </small>
                        </label>

                        <input type="password" name="password">

                    </div>


                    <div class="form-group">

                        <label>Konfirmasi Password Baru</label>

                        <input type="password" name="password_confirmation">

                    </div>


                    <div class="form-group">

                        <label>Status</label>

                        <select name="status" required>

                            <option value="active"
                                {{ $customer->status === 'active' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="inactive"
                                {{ $customer->status === 'inactive' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>

                        </select>

                    </div>

                </div>


                <div class="modal-footer">

                    <button type="button"
                        class="btn-secondary"
                        onclick="closeModal('editModal{{ $customer->id }}')">

                        Batal

                    </button>

                    <button type="submit" class="btn-primary">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

@endforeach


{{-- =====================================
     POPUP KONFIRMASI LOGOUT
====================================== --}}

<div class="logout-modal" id="logoutModal">

    <div class="logout-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="logoutTitle">

        <div class="logout-modal-icon">
            <i class="bi bi-box-arrow-right"></i>
        </div>

        <h3 id="logoutTitle">
            Keluar dari Akun?
        </h3>

        <p>
            Apakah kamu yakin ingin keluar dari dashboard admin PizzaMozza?
        </p>

        <div class="logout-modal-actions">

            <button type="button"
                class="cancel-logout"
                onclick="closeLogoutModal()">

                Batal

            </button>

            <button type="button"
                class="confirm-logout"
                onclick="confirmLogout()">

                Ya, Keluar

            </button>

        </div>

    </div>

</div>


{{-- =====================================
     JAVASCRIPT
====================================== --}}

<script>

    // Membuka modal
    function openModal(id) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }


    // Menutup modal
    function closeModal(id) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    }


    // Menutup modal ketika klik area luar
    function closeOutside(event, id) {
        if (event.target.id === id) {
            closeModal(id);
        }
    }


    // Menutup modal menggunakan tombol Escape
    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {

            document
                .querySelectorAll('.modal.show')
                .forEach(function(modal) {
                    modal.classList.remove('show');
                });

            document.body.style.overflow = '';

            closeLogoutModal();
        }

    });


    // Membuka popup logout
    function openLogoutModal() {
        document.getElementById('logoutModal').classList.add('show');
    }


    // Menutup popup logout
    function closeLogoutModal() {
        document.getElementById('logoutModal').classList.remove('show');
    }


    // Konfirmasi logout
    function confirmLogout() {
        document.getElementById('logoutForm').submit();
    }


    // Menutup popup logout ketika klik area luar
    document.getElementById('logoutModal').addEventListener('click', function(event) {

        if (event.target === this) {
            closeLogoutModal();
        }

    });

</script>

</body>
</html>