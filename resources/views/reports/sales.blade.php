@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@push('styles')
<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f6f8;
            color: #333;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 265px;
            background: #941919;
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
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #b52d2d;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 21px;
        }

        .brand h1 {
            color: #fff;
            font-size: 23px;
        }

        .brand p {
            color: #f5dede;
            font-size: 11px;
            margin-top: 4px;
        }

        .sidebar-menu {
            padding: 25px 15px;
        }

        .menu-title {
            color: #f5dede;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: .8px;
            margin: 0 12px 15px;
            text-transform: uppercase;
        }

        .menu-list {
            list-style: none;
        }

        .menu-item {
            margin-bottom: 5px;
        }

        .menu-link {
            min-height: 49px;
            padding: 0 15px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            gap: 13px;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #b52d2d;
        }

        .menu-icon {
            width: 22px;
            font-size: 17px;
            text-align: center;
        }

        /* =========================
           PROFIL ADMIN
        ========================= */

        .sidebar-bottom {
            margin-top: auto;
            padding: 18px;
            border-top: 1px solid rgba(255, 255, 255, .15);
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 17px;
        }

        .admin-avatar {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            background: #b52d2d;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .admin-info strong {
            display: block;
            color: #fff;
            font-size: 12px;
        }

        .admin-info span {
            display: block;
            color: #f5dede;
            font-size: 10px;
            margin-top: 4px;
        }

        .logout-button {
            width: 100%;
            height: 42px;
            border: none;
            border-radius: 9px;
            background: #fff;
            color: #941919;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #f5dede;
        }

        /* =========================
           MAIN CONTENT
        ========================= */

        .main-wrapper {
            margin-left: 265px;
            min-height: 100vh;
        }

        .topbar {
            height: 72px;
            padding: 0 35px;
            background: #fff;
            border-bottom: 1px solid #e8e8e8;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-title h3 {
            font-size: 16px;
            color: #333;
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
            font-size: 12px;
        }

        .topbar-info span {
            display: block;
            color: #999;
            font-size: 10px;
            margin-top: 4px;
        }

        .topbar-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff0f0;
            color: #941919;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* =========================
           CONTENT
        ========================= */

        .content {
            padding: 30px 35px;
            max-width: 1600px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading small {
            color: #ed1c24;
            font-size: 11px;
            font-weight: bold;
        }

        .page-heading h2 {
            font-size: 27px;
            margin-top: 8px;
            color: #292929;
        }

        .page-heading p {
            margin-top: 8px;
            color: #888;
            font-size: 12px;
        }

        /* =========================
           PANEL
        ========================= */

        .panel {
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 12px;
            margin-bottom: 22px;
            overflow: hidden;
        }

        .panel-header {
            padding: 20px 23px;
            border-bottom: 1px solid #eee;
        }

        .panel-header h3 {
            font-size: 15px;
            color: #333;
        }

        .panel-header h3 i {
            color: #941919;
            margin-right: 5px;
        }

        .panel-header p {
            margin-top: 6px;
            color: #999;
            font-size: 11px;
        }

        /* =========================
           FILTER LAPORAN
        ========================= */

        .filter-form {
            padding: 22px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
        }

        .filter-select {
            height: 43px;
            width: 210px;
            padding: 0 14px;
            margin-right: auto;
            border: 1px solid #dedede;
            border-radius: 8px;
            background: #fff;
            color: #444;
            font-size: 12px;
            outline: none;
        }

        .filter-select:focus {
            border-color: #941919;
        }

        .btn {
            height: 43px;
            min-width: 105px;
            padding: 0 18px;
            border: none;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .btn-filter {
            background: #941919;
            color: #fff;
        }

        .btn-filter:hover {
            background: #781313;
        }

        .btn-reset {
            background: #fff;
            color: #555;
            border: 1px solid #ddd;
        }

        .btn-reset:hover {
            background: #f5f5f5;
        }

        .btn-print {
            background: #27814c;
            color: #fff;
        }

        .btn-print:hover {
            background: #1d693c;
        }

        /* =========================
           SUMMARY CARDS
        ========================= */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 12px;
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 18px rgba(0, 0, 0, .04);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .green {
            background: #e8f7ed;
            color: #27814c;
        }

        .red {
            background: #fff0f0;
            color: #941919;
        }

        .orange {
            background: #fff3e3;
            color: #d18a22;
        }

        .stat-info span {
            display: block;
            font-size: 11px;
            color: #888;
            margin-bottom: 8px;
        }

        .stat-info strong {
            font-size: 20px;
            color: #292929;
        }

        /* =========================
           GRAFIK PENJUALAN
        ========================= */

        .chart-container {
            height: 370px;
            padding: 25px;
            position: relative;
        }

        .chart-canvas {
            height: 320px;
            position: relative;
        }

        .chart-empty {
            height: 300px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .chart-empty i {
            font-size: 45px;
            color: #941919;
            margin-bottom: 15px;
        }

        .chart-empty h4 {
            font-size: 15px;
            color: #444;
        }

        .chart-empty p {
            max-width: 400px;
            margin-top: 9px;
            color: #999;
            font-size: 11px;
            line-height: 1.7;
        }

        /* =========================
           PRODUK TERLARIS
        ========================= */

        .ranking-list {
            padding: 10px 23px;
        }

        .ranking-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid #eee;
            font-size: 12px;
        }

        .ranking-item:last-child {
            border-bottom: none;
        }

        .ranking-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .ranking-number {
            width: 30px;
            height: 30px;
            background: #fff0f0;
            color: #941919;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .ranking-name {
            font-weight: bold;
            color: #444;
        }

        .ranking-total {
            color: #941919;
            font-weight: bold;
        }

        /* =========================
           TABEL RIWAYAT PENJUALAN
        ========================= */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 950px;
            border-collapse: separate;
            border-spacing: 0;
        }

        thead {
            background: #faf7f5;
        }

        th {
            padding: 17px 18px;
            text-align: left;
            color: #776a64;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        td {
            padding: 18px;
            border-top: 1px solid #eee;
            font-size: 12px;
            color: #555;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fffaf8;
        }

        .order-number {
            color: #941919;
            font-weight: 700;
            white-space: nowrap;
        }

        .customer-name {
            font-size: 12px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .customer-email {
            color: #999;
            font-size: 10px;
        }

        .product-name {
            padding: 3px 0;
            color: #555;
        }

        .total-price {
            font-size: 12px;
            font-weight: 700;
            color: #333;
            white-space: nowrap;
        }

        .paid {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border-radius: 20px;
            background: #e8f7ed;
            color: #27814c;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .date {
            color: #777;
            line-height: 1.7;
            font-size: 11px;
            white-space: nowrap;
        }

        .quantity {
            font-weight: bold;
            color: #444;
        }

        /* =========================
           DATA KOSONG
        ========================= */

        .empty {
            padding: 45px 20px;
            text-align: center;
        }

        .empty i {
            font-size: 35px;
            color: #941919;
            margin-bottom: 12px;
        }

        .empty strong {
            display: block;
            font-size: 14px;
        }

        .empty p {
            color: #999;
            font-size: 11px;
            margin-top: 8px;
        }

        /* =========================
           MODAL LOGOUT
        ========================= */

        .logout-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 999;
        }

        .logout-modal.show {
            display: flex;
        }

        .logout-box {
            width: 350px;
            background: #fff;
            padding: 28px;
            border-radius: 13px;
            text-align: center;
        }

        .logout-box h3 {
            margin-bottom: 10px;
        }

        .logout-box p {
            color: #888;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .logout-actions {
            display: flex;
            gap: 10px;
        }

        .logout-actions button {
            flex: 1;
            height: 40px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .cancel-logout {
            background: #eee;
            color: #555;
        }

        .confirm-logout {
            background: #941919;
            color: #fff;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1000px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 220px;
            }

            .main-wrapper {
                margin-left: 220px;
            }

            .content {
                padding: 22px 18px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                padding: 0 18px;
            }

            .filter-form {
                gap: 10px;
            }

            .filter-select {
                width: 100%;
                margin-right: 0;
            }
        }

        /* =========================
           PRINT
        ========================= */

        @media print {
            body {
                background: #fff;
            }

            .sidebar,
            .topbar,
            .filter-panel,
            .logout-modal {
                display: none !important;
            }

            .main-wrapper {
                margin-left: 0;
            }

            .content {
                padding: 10px;
                max-width: 100%;
            }

            .panel,
            .stat-card {
                break-inside: avoid;
                box-shadow: none;
            }

            .page-heading h2 {
                font-size: 23px;
            }

            .chart-container {
                height: 300px;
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

            aside.sidebar ~ .main-wrapper {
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
@endpush

@section('content')

            <!-- JUDUL HALAMAN -->

            <div class="page-heading">

                <h2>Laporan Penjualan</h2>

                <p>
                    Informasi pendapatan, transaksi, dan produk terjual
                    di sistem PizzaMozza.
                </p>

            </div>

            <!-- FILTER LAPORAN -->

            <section class="panel filter-panel">

                <div class="panel-header">

                    <h3>
                        <i class="bi bi-funnel"></i>
                        Filter Laporan
                    </h3>

                    <p>
                        Pilih periode laporan penjualan.
                    </p>

                </div>

                <form action="{{ route('admin.sales-report.index') }}"
                    method="GET"
                    class="filter-form">

                    <select name="period" class="filter-select">

                        <option value="today"
                            {{ $period === 'today' ? 'selected' : '' }}>
                            Hari 
                        </option>

                        <option value="week"
                            {{ $period === 'week' ? 'selected' : '' }}>
                            Minggu 
                        </option>

                        <option value="month"
                            {{ $period === 'month' ? 'selected' : '' }}>
                            Bulan 
                        </option>

                        <option value="year"
                            {{ $period === 'year' ? 'selected' : '' }}>
                            Tahun 
                        </option>

                    </select>

                    <button type="submit" class="btn btn-filter">
                        <i class="bi bi-search"></i>
                        Tampilkan
                    </button>

                    <a href="{{ route('admin.sales-report.index') }}"
                        class="btn btn-reset">

                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </a>

                    <button type="button"
                        class="btn btn-print"
                        onclick="window.print()">

                        <i class="bi bi-printer"></i>
                        Cetak Laporan
                    </button>

                </form>

            </section>

            <!-- RINGKASAN PENJUALAN -->

            <div class="stats-grid">

                <div class="stat-card">

                    <div class="stat-icon green">
                        <i class="bi bi-wallet2"></i>
                    </div>

                    <div class="stat-info">

                        <span>Total Pendapatan</span>

                        <strong>
                            Rp{{ number_format($totalSales, 0, ',', '.') }}
                        </strong>

                    </div>

                </div>

                <div class="stat-card">

                    <div class="stat-icon red">
                        <i class="bi bi-receipt"></i>
                    </div>

                    <div class="stat-info">

                        <span>Total Transaksi</span>

                        <strong>
                            {{ number_format($totalTransactions, 0, ',', '.') }}
                        </strong>

                    </div>

                </div>

                <div class="stat-card">

                    <div class="stat-icon orange">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <div class="stat-info">

                        <span>Produk Terjual</span>

                        <strong>
                            {{ number_format($totalProducts, 0, ',', '.') }}
                        </strong>

                    </div>

                </div>

            </div>

            <!-- GRAFIK PENJUALAN -->

            <section class="panel">

                <div class="panel-header">

                    <h3>
                        <i class="bi bi-graph-up"></i>
                        Grafik Penjualan
                    </h3>

                    <p>
                        Grafik pendapatan berdasarkan tanggal transaksi.
                    </p>

                </div>

                <div class="chart-container">

                    @if (count($chartLabels) > 0)

                        <div class="chart-canvas">
                            <canvas id="salesChart"></canvas>
                        </div>

                    @else

                        <div class="chart-empty">

                            <i class="bi bi-bar-chart-line"></i>

                            <h4>Belum Ada Data Grafik</h4>

                            <p>
                                Grafik penjualan akan muncul setelah terdapat
                                transaksi yang memenuhi kriteria laporan
                                pada periode yang dipilih.
                            </p>

                        </div>

                    @endif

                </div>

            </section>

            <!-- PRODUK TERLARIS -->

            <section class="panel">

                <div class="panel-header">

                    <h3>
                        <i class="bi bi-trophy"></i>
                        Produk Terlaris
                    </h3>

                    <p>
                        Lima produk dengan jumlah penjualan tertinggi.
                    </p>

                </div>

                <div class="ranking-list">

                    @forelse ($productRanking as $product)

                        <div class="ranking-item">

                            <div class="ranking-left">

                                <div class="ranking-number">
                                    {{ $loop->iteration }}
                                </div>

                                <div class="ranking-name">
                                    {{ $product['name'] }}
                                </div>

                            </div>

                            <div class="ranking-total">
                                {{ $product['quantity'] }} terjual
                            </div>

                        </div>

                    @empty

                        <div class="empty">

                            <i class="bi bi-box-seam"></i>

                            <strong>Belum Ada Data Produk</strong>

                            <p>
                                Produk terlaris akan muncul setelah terdapat
                                transaksi yang memenuhi kriteria laporan.
                            </p>

                        </div>

                    @endforelse

                </div>

            </section>

            <!-- RIWAYAT PENJUALAN -->

            <section class="panel">

                <div class="panel-header">

                    <h3>
                        <i class="bi bi-receipt"></i>
                        Riwayat Penjualan
                    </h3>

                    <p>
                        Daftar transaksi yang telah selesai dan dibayar.
                    </p>

                </div>

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>
                                <th>NO</th>
                                <th>PESANAN</th>
                                <th>PELANGGAN</th>
                                <th>PRODUK</th>
                                <th>JUMLAH</th>
                                <th>TOTAL HARGA</th>
                                <th>PEMBAYARAN</th>
                                <th>TANGGAL</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($orders as $order)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <div class="order-number">
                                            #PM{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
                                        </div>
                                    </td>

                                    <td>

                                        <div class="customer-name">
                                            {{ $order->user->name ?? 'Pelanggan' }}
                                        </div>

                                        <div class="customer-email">
                                            {{ $order->user->email ?? '-' }}
                                        </div>

                                    </td>

                                    <td>

                                        @foreach ($order->items as $item)

                                            <div class="product-name">
                                                {{ $item->product->name ?? 'Produk dihapus' }}
                                            </div>

                                        @endforeach

                                    </td>

                                    <td>
                                        <span class="quantity">
                                            {{ $order->items->sum('quantity') }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="total-price">
                                            Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                        </div>
                                    </td>

                                    <td>

                                        <span class="paid">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Dibayar
                                        </span>

                                    </td>

                                    <td>

                                        <div class="date">

                                            {{ $order->created_at->format('d/m/Y') }}

                                            <br>

                                            {{ $order->created_at->format('H:i') }} WIB

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8">

                                        <div class="empty">

                                            <i class="bi bi-inbox"></i>

                                            <strong>Belum Ada Penjualan</strong>

                                            <p>
                                                Transaksi yang selesai dan dibayar
                                                akan muncul di halaman laporan ini.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>

@endsection

@push('scripts')
    <script>
        /*
        |--------------------------------------------------------------------------
        | GRAFIK PENJUALAN
        |--------------------------------------------------------------------------
        */

        const chartLabels = @json($chartLabels);
        const chartValues = @json($chartValues);

        const chartElement = document.getElementById('salesChart');

        const rupiahFormatter = new Intl.NumberFormat('id-ID');

        if (chartElement) {

            new Chart(chartElement, {

                type: 'line',

                data: {
                    labels: chartLabels,

                    datasets: [
                        {
                            data: chartValues,

                            backgroundColor: 'rgba(148, 25, 25, 0.85)',
                            hoverBackgroundColor: '#b52d2d',

                            borderColor: '#941919',
                            borderWidth: 1,

                            borderRadius: 6,
                            borderSkipped: false,

                            maxBarThickness: 46,
                            categoryPercentage: 0.75,
                            barPercentage: 0.8
                        }
                    ]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },

                    plugins: {

                        // Legenda Pendapatan disembunyikan.
                        legend: {
                            display: false
                        },

                        tooltip: {
                            backgroundColor: '#292929',
                            titleColor: '#fff',
                            bodyColor: '#fff',

                            padding: 12,
                            displayColors: false,

                            callbacks: {
                                label: function(context) {
                                    return 'Pendapatan: Rp' +
                                        rupiahFormatter.format(context.raw || 0);
                                }
                            }
                        }
                    },

                    scales: {

                        x: {
                            grid: {
                                display: false
                            },

                            ticks: {
                                color: '#888',

                                font: {
                                    size: 11
                                }
                            }
                        },

                        y: {
                            beginAtZero: true,

                            ticks: {
                                color: '#888',

                                precision: 0,

                                callback: function(value) {
                                    return 'Rp' +
                                        new Intl.NumberFormat('id-ID', {
                                            notation: 'compact',
                                            maximumFractionDigits: 1
                                        }).format(value);
                                }
                            },

                            grid: {
                                color: '#eeeeee'
                            }
                        }
                    }
                }
            });
        }

    </script>
@endpush