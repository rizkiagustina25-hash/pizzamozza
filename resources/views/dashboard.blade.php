<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PizzaMozza</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --dashboard-red: #941919;
            --dashboard-red-hover: #b52d2d;
        }

        body {
            font-family: Calibri, 'Segoe UI', sans-serif;
            font-size: 15px;
            background: #fffaf3;
            color: #34241f;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        .app {
            min-height: 100vh;
        }

        /* ================= SIDEBAR PELANGGAN ================= */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 265px;
            height: 100vh;
            background: var(--dashboard-red);
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform .25s ease;
        }

        .brand {
            height: 88px;
            min-height: 88px;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid #ffffff25;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--dashboard-red-hover);
            color: white;
            font-size: 21px;
        }

        .brand-text {
            color: white;
            font-size: 26px;
            font-weight: 600;
            letter-spacing: -.3px;
        }

        .brand-text span {
            color: #ffffff;
        }

        .brand-subtitle {
            margin-top: 2px;
            color: #f2caca;
            font-size: 13px;
            font-weight: 400;
        }

        .sidebar-section {
            padding: 24px 15px;
        }

        .sidebar-title {
            padding: 0 12px 13px;
            color: #e9bdbd;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            font-weight: 600;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-link {
            min-height: 45px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 9px;
            color: #f8eaea;
            font-size: 15.5px;
            font-weight: 500;
            transition: .2s ease;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: var(--dashboard-red-hover);
            color: white;
        }

        .sidebar-icon {
            width: 20px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 18px 16px;
            border-top: 1px solid #ffffff25;
        }

        .user-mini {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 13px;
            padding: 0;
            background: transparent;
        }

        .user-avatar,
        .profile-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 50%;
            background: #ffe0e0;
            color: var(--dashboard-red);
            font-weight: 600;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            font-size: 17px;
        }

        .user-avatar img,
        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-info {
            min-width: 0;
            flex: 1;
        }

        .user-name {
            color: white;
            font-size: 14.5px;
            font-weight: 600;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-role {
            margin-top: 2px;
            color: #e9bdbd;
            font-size: 13px;
        }

        .sidebar-logout {
            width: 100%;
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 10px;
            border: none;
            border-radius: 8px;
            background: white;
            color: var(--dashboard-red);
            font-size: 14.5px;
            font-weight: 600;
            transition: .2s ease;
        }

        .sidebar-logout:hover {
            background: #fbe9e9;
        }

        .sidebar-login {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px;
            border-radius: 8px;
            background: white;
            color: var(--dashboard-red);
            font-size: 15px;
            font-weight: 600;
        }

        .sidebar-login:hover {
            background: #fbe9e9;
        }

        /* ================= MAIN CONTENT ================= */

        .main-wrapper {
            min-height: 100vh;
            margin-left: 265px;
        }

        .topbar {
            height: 88px;
            min-height: 88px;
            position: sticky;
            top: 0;
            z-index: 50;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            gap: 20px;
            background: #fffdf9;
            border-bottom: 1px solid #f0e1d5;
        }

        .topbar-heading {
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 150px;
            flex-shrink: 0;
        }

        .topbar-title {
            margin: 0;
            font-size: 25px;
            font-weight: 600;
            color: #3b2925;
        }

        .topbar-description {
            margin-top: 3px;
            color: #907d73;
            font-size: 14px;
        }

        .search-box {
            flex: 1;
            max-width: 420px;
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-icon {
            position: absolute;
            left: 14px;
            color: #907d73;
            display: flex;
            align-items: center;
            pointer-events: none;
        }

        .search-box input {
            width: 100%;
            height: 42px;
            padding: 0 16px 0 40px;
            border: 1px solid #ead9cc;
            border-radius: 10px;
            background: #fffaf5;
            color: #34241f;
            font-size: 14.5px;
            outline: none;
            transition: border-color .2s ease, background .2s ease;
        }

        .search-box input:focus {
            border-color: var(--dashboard-red);
            background: #ffffff;
        }

        .topbar-actions {
            margin-left: auto;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            flex-shrink: 0;
        }

        .mobile-menu {
            display: none;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 8px;
            background: #fbe9e4;
            color: var(--dashboard-red);
        }

        .cart-button {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            position: relative;
            display: grid;
            place-items: center;
            background: #fbe9e4;
            color: var(--dashboard-red);
        }

        .cart-badge {
            position: absolute;
            top: -3px;
            right: -3px;
            min-width: 18px;
            height: 18px;
            padding: 0 4px;
            border-radius: 10px;
            background: #c52c2c;
            color: white;
            display: grid;
            place-items: center;
            font-size: 11.5px;
        }

        .login-button,
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            border: 0;
            border-radius: 8px;
            background: var(--dashboard-red);
            color: white;
            font-size: 15px;
            font-weight: 600;
        }

        .login-button:hover,
        .btn-primary:hover {
            background: var(--dashboard-red-hover);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            border: 1px solid var(--dashboard-red);
            border-radius: 8px;
            background: white;
            color: var(--dashboard-red);
            font-size: 15px;
            font-weight: 600;
        }

        .content {
            padding: 38px 30px 30px;
        }

        .page-title {
            margin-bottom: 6px;
            font-size: 30px;
            font-weight: 600;
        }

        .page-subtitle {
            margin-bottom: 25px;
            color: #907d73;
            font-size: 15.5px;
        }

        .btn-saya {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            background: #c52c2c;
            color: white;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-saya:hover {
            background: #a82020;
            color: white;
        }

        .btn-saya i {
            font-size: 17px;
        }

        /* ================= LANDING ================= */

        .landing-preview {
            min-height: 330px;
            margin-bottom: 30px;
            padding: 40px;
            border-radius: 22px;
            background: linear-gradient(135deg, #fff0e8, #ffe1d1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            overflow: hidden;
        }

        .landing-content {
            max-width: 560px;
        }

        .landing-badge {
            display: inline-block;
            margin-bottom: 15px;
            padding: 7px 14px;
            border-radius: 20px;
            background: white;
            color: var(--dashboard-red);
            font-size: 13px;
            font-weight: 600;
        }

        .landing-title {
            margin-bottom: 15px;
            font-size: 42px;
            font-weight: 600;
            line-height: 1.15;
        }

        .landing-title span {
            color: var(--dashboard-red-hover);
        }

        .landing-description {
            margin-bottom: 23px;
            color: #705e54;
            font-size: 16.5px;
            line-height: 1.65;
        }

        .landing-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .landing-visual {
            width: 190px;
            height: 190px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: white;
            font-size: 85px;
            box-shadow: 0 15px 35px #00000010;
        }

        /* ================= BANNER PELANGGAN ================= */

        .customer-banner {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            min-height: 270px;
            margin: 0 0 28px;
            padding: 34px 38px;
            overflow: hidden;
            isolation: isolate;
            border-radius: 22px;
            background: linear-gradient(105deg, #8f1717 0%, #b52b20 48%, #e87527 100%);
            box-shadow: 0 12px 28px rgba(120, 28, 20, .15);
        }

        .customer-banner::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(90deg, rgba(105, 15, 15, .96) 0%, rgba(151, 27, 20, .91) 46%, rgba(151, 27, 20, .20) 100%);
        }

        .customer-banner-content {
            position: relative;
            z-index: 2;
            width: min(62%, 620px);
            color: #fffaf3;
        }

        .customer-banner-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 13px;
            padding: 7px 13px;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 30px;
            background: rgba(255, 255, 255, .13);
            color: #fff2d8;
            font-size: 13px;
            font-weight: 600;
        }

        .customer-banner-title {
            margin: 0 0 11px;
            color: #fffaf3;
            font-size: clamp(27px, 3vw, 39px);
            font-weight: 700;
            line-height: 1.15;
        }

        .customer-banner-title span {
            color: #ffd16b;
        }

        .customer-banner-description {
            max-width: 520px;
            margin: 0 0 20px;
            color: #ffede0;
            font-size: 15.5px;
            line-height: 1.65;
        }

        .customer-banner-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 46px;
            padding: 12px 21px;
            border-radius: 10px;
            background: #ffb33e;
            color: #632016;
            font-size: 15px;
            font-weight: 700;
            box-shadow: 0 6px 15px rgba(55, 15, 8, .18);
            transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
        }

        .customer-banner-button:hover {
            transform: translateY(-2px);
            background: #ffd078;
            color: #632016;
            box-shadow: 0 9px 18px rgba(55, 15, 8, .23);
        }

        .customer-banner-image {
            position: absolute;
            z-index: 0;
            top: 0;
            right: 0;
            width: 49%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            opacity: .9;
            -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 35%);
            mask-image: linear-gradient(90deg, transparent 0%, #000 35%);
        }

        .customer-banner-decoration {
            display: none !important;
        }

        /* ================= DASHBOARD SUMMARY (2x2 MODERN) ================= */

        .dashboard-summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin: 25px 0 32px;
        }

        .summary-card {
            min-height: 118px;
            padding: 22px 24px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            background: linear-gradient(145deg, #ffffff 0%, #fffcf8 100%);
            border: 1px solid #efe0d3;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(72, 44, 26, 0.045);
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .summary-card:hover {
            transform: translateY(-4px);
            border-color: #e3cbb8;
            box-shadow: 0 14px 30px rgba(72, 44, 26, 0.08);
        }

        .summary-card::before {
            content: "";
            position: absolute;
            top: 18px;
            bottom: 18px;
            left: 0;
            width: 5px;
            border-radius: 0 6px 6px 0;
            background: var(--accent, #8856df);
        }

        .summary-card:nth-child(1) {
            --accent: #8856df;
            --icon-bg: #f3edff;
            --icon-color: #7742d6;
        }

        .summary-card:nth-child(2) {
            --accent: #ef9b35;
            --icon-bg: #fff3e0;
            --icon-color: #df8214;
        }

        .summary-card:nth-child(3) {
            --accent: #f59e0b;
            --icon-bg: #fff7e6;
            --icon-color: #d97706;
        }

        .summary-card:nth-child(4) {
            --accent: #e64b4b;
            --icon-bg: #fdeaea;
            --icon-color: #d63636;
        }

        .summary-label {
            display: block;
            margin-bottom: 8px;
            color: #7d695e;
            font-size: 15.5px;
            font-weight: 500;
        }

        .summary-value {
            color: #2d1e1a;
            font-size: 35px;
            font-weight: 600;
            letter-spacing: -0.3px;
            line-height: 1.1;
        }

        .summary-icon {
            width: 54px;
            height: 54px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 16px;
            background: var(--icon-bg, #faf1eb);
            color: var(--icon-color, #34241f);
            font-size: 23px;
            transition: transform 0.25s ease;
        }

        .summary-card:hover .summary-icon {
            transform: scale(1.06);
        }

        /* ================= QUICK MENU (MODERN) ================= */

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .quick-card {
            min-height: 122px;
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            border-radius: 18px;
            box-shadow: 0 6px 18px rgba(52, 36, 31, 0.04);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .quick-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 28px rgba(52, 36, 31, 0.09);
        }

        .quick-card h3 {
            margin-bottom: 4px;
            color: #2d1e1a;
            font-size: 16.5px;
            font-weight: 600;
        }

        .quick-card p {
            color: #6e5f57;
            font-size: 13.5px;
            line-height: 1.4;
        }

        .quick-icon {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 15px;
            background: #ffffff;
            font-size: 20px;
            transition: transform 0.25s ease;
        }

        .quick-card:hover .quick-icon {
            transform: scale(1.06);
        }

        .quick-arrow {
            margin-left: auto;
            width: 28px;
            height: 28px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.72);
            color: #4b3832;
            font-size: 18px;
            font-weight: 600;
            transition: transform 0.25s ease, background 0.25s ease;
        }

        .quick-card:hover .quick-arrow {
            background: #ffffff;
            transform: translateX(3px);
        }

        .orange {
            background: linear-gradient(135deg, #fff6ea 0%, #ffebd2 100%);
            border: 1px solid #f7dec0;
        }

        .orange .quick-icon {
            color: #e07a16;
            box-shadow: 0 6px 14px rgba(224, 122, 22, 0.16);
        }

        .blue {
            background: linear-gradient(135deg, #f0f7ff 0%, #e1eeff 100%);
            border: 1px solid #cde0fa;
        }

        .blue .quick-icon {
            color: #2563eb;
            box-shadow: 0 6px 14px rgba(37, 99, 235, 0.15);
        }

        .green {
            background: linear-gradient(135deg, #eefbf3 0%, #dcf5e6 100%);
            border: 1px solid #c5ebd5;
        }

        .green .quick-icon {
            color: #16a34a;
            box-shadow: 0 6px 14px rgba(22, 163, 74, 0.15);
        }

        .purple {
            background: linear-gradient(135deg, #f5f1ff 0%, #eae2ff 100%);
            border: 1px solid #d9ccff;
            cursor: pointer;
        }

        .purple .quick-icon {
            color: #7c3aed;
            box-shadow: 0 6px 14px rgba(124, 58, 237, 0.15);
        }

        /* ================= SECTION ================= */

        .section {
            margin-bottom: 30px;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 600;
        }

        .section-link {
            color: var(--dashboard-red);
            font-size: 14.5px;
            font-weight: 600;
        }

        .latest-orders-card,
        .orders-card,
        .profile-card {
            background: white;
            border: 1px solid #f0e1d5;
            border-radius: 16px;
            box-shadow: 0 4px 15px #482c1a05;
        }

        .latest-orders-card {
            padding: 24px;
            overflow-x: auto;
        }

        .latest-orders-card h2 {
            margin-bottom: 20px;
            font-size: 21px;
            font-weight: 600;
        }

        .latest-orders-table {
            width: 100%;
            border-collapse: collapse;
        }

        .latest-orders-table th,
        .latest-orders-table td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #f2e8e0;
            font-size: 15px;
        }

        .latest-orders-table th {
            color: #907d73;
            font-size: 13.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .latest-orders-table tr:last-child td {
            border-bottom: 0;
        }

        .order-product {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 155px;
        }

        .order-product img {
            width: 43px;
            height: 43px;
            object-fit: cover;
            border-radius: 9px;
        }

        .order-action {
            display: inline-block;
            padding: 9px 14px;
            border-radius: 7px;
            background: var(--dashboard-red);
            color: white;
            font-size: 13.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .order-action:hover {
            background: var(--dashboard-red-hover);
        }

        .order-empty {
            padding: 28px !important;
            text-align: center !important;
            color: #907d73;
            font-size: 15px;
        }


        /* BADGE BEST SELLER SAW */
        .best-seller-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 5;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 11px;
            border-radius: 20px;
            background: linear-gradient(135deg, #f6bd42, #e58b16);
            color: #54280b;
            font-size: 11px;
            font-weight: 700;
            line-height: 1;
            box-shadow: 0 3px 10px rgba(80, 40, 5, .2);
        }

        .best-seller-badge i {
            font-size: 11px;
        }

        /* ================= PRODUCT CARDS ================= */

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 23px;
            align-items: stretch;
        }

        .product-card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow: hidden;
            background: #fff;
            border: 1px solid #f0dfd3;
            border-radius: 20px;
            box-shadow: 0 5px 16px rgba(80, 35, 20, .045);
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            border-color: #e7c4b5;
            box-shadow: 0 13px 27px rgba(80, 35, 20, .11);
        }

        .product-image {
            position: relative;
            width: 100%;
            height: 213px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #f8f0e9;
            font-size: 55px;
        }

        .product-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .55s cubic-bezier(.2, .8, .2, 1);
        }

        .product-card:hover .product-image img {
            transform: scale(1.06);
        }

        .product-placeholder {
            font-size: 55px;
        }

        .product-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 18px 19px 19px;
        }

        .product-name {
            margin: 0 0 9px;
            color: #34241f;
            font-size: 18px;
            line-height: 1.35;
            font-weight: 700;
        }

        .product-price {
            margin-top: auto;
            margin-bottom: 14px;
            padding-top: 2px;
            color: #941919;
            font-size: 18px;
            font-weight: 800;
        }

        .product-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            min-height: 42px;
            margin-top: auto;
            padding: 10px 14px;
            border: 1px solid #941919;
            border-radius: 10px;
            background: #941919;
            color: #fff;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 5px 12px rgba(148, 25, 25, .13);
            transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
        }

        .product-button::after {
            content: "→";
            font-size: 16px;
            line-height: 1;
        }

        .product-button:hover {
            transform: translateY(-2px);
            background: #b52d2d;
            border-color: #b52d2d;
            color: #fff;
            box-shadow: 0 8px 16px rgba(148, 25, 25, .2);
        }

        /* ================= STAR RATING INLINE ================= */

.star-rating-wrap {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.star-rating-group {
    display: inline-flex;
    flex-direction: row-reverse;
    gap: 4px;
}

.star-rating-group label {
    cursor: pointer;
    font-size: 21px;
    color: #d6c7bc;
    transition: transform 0.15s ease, color 0.15s ease;
    display: inline-flex;
    align-items: center;
}

.star-rating-group label:hover,
.star-rating-group label:hover ~ label {
    color: #fbbf24 !important;
    transform: scale(1.2);
}

.star-rating-group input:checked ~ label {
    color: #f59e0b !important;
}

.star-rating-group label:active {
    transform: scale(0.92);
}

.star-rating-label-text {
    font-size: 12px;
    font-weight: 700;
    color: #b45309;
    min-width: 72px;
}
        /* ================= PROFILE ================= */

        .profile-card {
            max-width: 760px;
            padding: 25px;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .profile-avatar {
            width: 70px;
            height: 70px;
            flex-shrink: 0;
            font-size: 28px;
        }

        .profile-name {
            font-size: 21px;
            font-weight: 600;
        }

        .profile-email {
            margin-top: 4px;
            color: #99877e;
            font-size: 14.5px;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .profile-field {
            padding: 15px;
            border-radius: 9px;
            background: #fffaf5;
        }

        .profile-label {
            margin-bottom: 6px;
            color: #99877e;
            font-size: 12.5px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .profile-value {
            font-size: 15.5px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        /* ================= EMPTY STATE ================= */

        .empty-state {
            padding: 40px 20px;
            text-align: center;
            background: white;
            border: 1px solid #f0e1d5;
            border-radius: 14px;
        }

        .empty-icon {
            margin-bottom: 12px;
            font-size: 43px;
        }

        .empty-state h3 {
            margin-bottom: 8px;
            font-size: 19px;
            font-weight: 600;
        }

        .empty-state p {
            margin-bottom: 18px;
            color: #99877e;
            font-size: 14.5px;
        }

        .footer {
            padding: 25px;
            text-align: center;
            color: #99877e;
            font-size: 13.5px;
        }

        /* ================= MODAL LOGOUT ================= */

        .logout-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(35, 15, 15, 0.55);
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
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.2);
            animation: popupFadeIn 0.2s ease;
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
            color: var(--dashboard-red);
            font-size: 28px;
        }

        .logout-dialog h3 {
            margin-bottom: 10px;
            color: #34241f;
            font-size: 23px;
            font-weight: 600;
        }

        .logout-dialog p {
            margin-bottom: 24px;
            color: #81716a;
            font-size: 15px;
            line-height: 1.55;
        }

        .logout-modal-actions {
            display: flex;
            gap: 10px;
        }

        .logout-modal-actions button {
            flex: 1;
            min-height: 42px;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .cancel-logout {
            border: 1px solid #e5d4c9;
            background: #ffffff;
            color: #59453d;
        }

        .cancel-logout:hover {
            background: #f5ebe3;
        }

        .confirm-logout {
            border: none;
            background: var(--dashboard-red);
            color: #ffffff;
        }

        .confirm-logout:hover {
            background: var(--dashboard-red-hover);
        }

        @keyframes popupFadeIn {
            from {
                opacity: 0;
                transform: translateY(10px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* ================= MODAL PENGANTARAN ================= */

        .delivery-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(35, 15, 15, 0.55);
        }

        .delivery-modal.show {
            display: flex;
        }

        .delivery-dialog {
            position: relative;
            width: 100%;
            max-width: 430px;
            padding: 30px 26px 26px;
            background: #fffaf3;
            border: 1px solid #f0e1d5;
            border-radius: 20px;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.22);
            text-align: center;
            animation: popupFadeIn 0.2s ease;
        }

        .delivery-close-x {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 50%;
            background: #f5ebe2;
            color: #5c433b;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .delivery-close-x:hover {
            background: #ead9cc;
        }

        .delivery-modal-icon {
            width: 62px;
            height: 62px;
            margin: 0 auto 14px;
            border-radius: 50%;
            background: #f8e5e2;
            color: var(--dashboard-red);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .delivery-dialog h3 {
            margin: 0 0 6px;
            color: #34241f;
            font-size: 23px;
            font-weight: 600;
        }

        .delivery-subtitle {
            margin: 0 0 18px;
            color: #8c786e;
            font-size: 15px;
        }

        .delivery-rates {
            display: flex;
            flex-direction: column;
            gap: 12px;
            text-align: left;
            margin-bottom: 16px;
        }

        .rate-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 14px;
            background: #ffffff;
            border: 1px solid #eeded2;
        }

        .rate-item.free {
            border-left: 4px solid #18a875;
        }

        .rate-item.paid {
            border-left: 4px solid var(--dashboard-red);
        }

        .rate-badge {
            padding: 6px 11px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 600;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .rate-item.free .rate-badge {
            background: #eaf8ef;
            color: #18a875;
        }

        .rate-item.paid .rate-badge {
            background: #f8e5e2;
            color: var(--dashboard-red);
        }

        .rate-detail strong {
            display: block;
            color: #34241f;
            font-size: 15.5px;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .rate-detail span {
            display: block;
            color: #7d6a60;
            font-size: 14px;
            line-height: 1.4;
        }

        .delivery-note {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            padding: 10px 12px;
            margin-bottom: 20px;
            border-radius: 10px;
            background: #f8efe6;
            color: #6b5349;
            font-size: 14px;
            text-align: left;
            line-height: 1.45;
        }

        .delivery-note strong {
            font-weight: 600;
        }

        .delivery-note i {
            color: var(--dashboard-red);
            font-size: 15px;
            margin-top: 2px;
        }

        .delivery-confirm-btn {
            width: 100%;
            height: 44px;
            border: none;
            border-radius: 10px;
            background: var(--dashboard-red);
            color: #ffffff;
            font-size: 15.5px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .delivery-confirm-btn:hover {
            background: var(--dashboard-red-hover);
        }

        /* ================= ICON ================= */

        .brand-icon i {
            color: white;
        }

        .sidebar-icon i {
            font-size: 17px;
        }

        .summary-icon i,
        .quick-icon i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .search-icon i {
            font-size: 15px;
        }

        .cart-button i {
            font-size: 19px;
        }

        .mobile-menu i {
            font-size: 21px;
        }

        /* ================= RESPONSIVE ================= */

        @media(max-width: 1200px) {
            .dashboard-summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .quick-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .product-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 20px;
            }
        }

        @media(max-width: 800px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
            }

            .mobile-menu {
                display: inline-flex;
            }

            .content {
                padding: 30px 18px 22px;
            }

            .customer-banner {
                min-height: 250px;
                padding: 28px;
            }

            .customer-banner-content {
                width: 70%;
            }

            .customer-banner-image {
                width: 52%;
            }

            .landing-preview {
                flex-direction: column;
                text-align: center;
                padding: 30px 20px;
            }

            .landing-actions {
                justify-content: center;
            }

            .landing-visual {
                width: 140px;
                height: 140px;
                font-size: 65px;
            }

            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }

            .product-image {
                height: 185px;
            }

            .product-info {
                padding: 15px;
            }
        }

        @media(max-width: 550px) {
            .topbar {
                padding: 12px 15px;
                gap: 10px;
            }

            .mobile-menu {
                display: inline-flex;
                flex-shrink: 0;
            }

            .topbar-heading {
                min-width: 0;
                flex: 1;
            }

            .topbar-title {
                font-size: 20px;
            }

            .topbar-description {
                font-size: 12.5px;
            }

            .search-box {
                display: none;
            }

            .topbar-actions {
                margin-left: auto;
                gap: 8px;
            }

            .login-button {
                padding: 10px 12px;
            }

            .content {
                padding: 28px 14px 20px;
            }

            .customer-banner {
                min-height: 0;
                padding: 28px 22px 170px;
                align-items: flex-start;
            }

            .customer-banner-content {
                width: 100%;
            }

            .customer-banner-title {
                font-size: 29px;
            }

            .customer-banner-description {
                font-size: 14px;
            }

            .customer-banner-image {
                top: auto;
                bottom: 0;
                width: 100%;
                height: 155px;
                opacity: .72;
                -webkit-mask-image: linear-gradient(180deg, transparent 0%, #000 42%);
                mask-image: linear-gradient(180deg, transparent 0%, #000 42%);
            }

            .dashboard-summary,
            .quick-grid,
            .product-grid,
            .profile-grid {
                grid-template-columns: 1fr;
            }

            .product-image {
                height: 220px;
            }

            .landing-title {
                font-size: 32px;
            }

            .latest-orders-card {
                padding: 15px;
            }

            .latest-orders-table {
                min-width: 600px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .product-card,
            .product-image img,
            .product-button {
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    @php
        $menu = request('menu', request()->routeIs('products.index') ? 'products' : 'home');
        $currentMenu = $menu;

        $allOrders = $allOrders ?? (auth()->check()
            ? \App\Models\Order::with(['items.product'])->where('user_id', auth()->id())->latest()->get()
            : collect());

        $processingCount = $processingCount ?? $allOrders->filter(
            fn($o) => strtolower((string) $o->status) === 'processing'
        )->count();

        $pendingCount = $pendingCount ?? $allOrders->filter(
            fn($o) => strtolower((string) $o->status) === 'pending'
        )->count();

        $latestOrders = $latestOrders ?? $allOrders->take(5);

        // Hitung jumlah produk dari pesanan selesai yang belum dinilai
        $userReviewsByOrder = auth()->check()
            ? \App\Models\ProductReview::where('user_id', auth()->id())
                ->get()
                ->groupBy('order_id')
            : collect();

        $unratedCount = $allOrders
            ->filter(fn($order) => strtolower((string) $order->status) === 'completed')
            ->sum(function ($order) use ($userReviewsByOrder) {
                $reviewedProductIds = ($userReviewsByOrder->get($order->id) ?? collect())
                    ->pluck('product_id')
                    ->toArray();

                return ($order->items ?? collect())
                    ->filter(fn($item) => !in_array($item->product_id, $reviewedProductIds))
                    ->count();
            });

        $pageTitles = [
            'home' => 'Dashboard',
            'products' => 'Produk',
            'orders' => 'Pesanan Saya',
            'profile' => 'Akun Saya',
        ];

        $pageDescriptions = [
            'home' => 'Selamat datang di PizzaMozza!',
            'products' => 'Temukan pizza favorit kamu.',
            'orders' => 'Lihat status, riwayat pesanan, dan beri ulasan menu.',
            'profile' => 'Informasi akun dan alamat pengiriman kamu.',
        ];

        $userFotoUrl = null;
        if (auth()->check() && auth()->user()->foto_profile) {
            $rawFoto = ltrim(auth()->user()->foto_profile, '/');
            foreach (['profile/' . $rawFoto, 'storage/' . $rawFoto, $rawFoto] as $fotoPath) {
                if (file_exists(public_path($fotoPath))) {
                    $userFotoUrl = asset($fotoPath);
                    break;
                }
            }
            $userFotoUrl ??= asset('profile/' . $rawFoto);
        }
    @endphp

    <div class="app">

        <!-- ================= SIDEBAR PELANGGAN ================= -->

        <aside class="sidebar" id="sidebar">

            <div class="brand">
                <div class="brand-icon">
                    <i class="fa-solid fa-pizza-slice"></i>
                </div>

                <div>
                    <div class="brand-text">Pizza<span>Mozza</span></div>
                    <div class="brand-subtitle">Fresh, Tasty, Happiness!</div>
                </div>
            </div>

            <div class="sidebar-section">

                <div class="sidebar-title">Main Menu</div>

                <ul class="sidebar-menu">

                    <li>
                        <a href="{{ route('dashboard') }}" class="sidebar-link {{ $menu === 'home' ? 'active' : '' }}">
                            <span class="sidebar-icon">
                                <i class="bi bi-grid-1x2-fill"></i>
                            </span>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('products.index') }}"
                            class="sidebar-link {{ $menu === 'products' || request()->routeIs('products.index') ? 'active' : '' }}">
                            <span class="sidebar-icon">
                                <i class="bi bi-box-seam"></i>
                            </span>
                            <span>Produk</span>
                        </a>
                    </li>

                    @auth
                        <li>
                            <a href="{{ route('dashboard') }}?menu=orders"
                                class="sidebar-link {{ $menu === 'orders' ? 'active' : '' }}">
                                <span class="sidebar-icon">
                                    <i class="bi bi-bag-check"></i>
                                </span>
                                <span>Pesanan Saya</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('dashboard') }}?menu=profile"
                                class="sidebar-link {{ $menu === 'profile' ? 'active' : '' }}">
                                <span class="sidebar-icon">
                                    <i class="bi bi-person-circle"></i>
                                </span>
                                <span>Akun Saya</span>
                            </a>
                        </li>
                    @endauth

                </ul>
            </div>

            <div class="sidebar-bottom">

                @auth
                    <div class="user-mini">

                        <div class="user-avatar">
                            @if ($userFotoUrl)
                                <img src="{{ $userFotoUrl }}" alt="Foto profil"
                                    onerror="this.style.display='none'; this.parentElement.textContent='{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}';">
                            @else
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            @endif
                        </div>

                        <div class="user-info">
                            <div class="user-name">
                                {{ auth()->user()->name }}
                            </div>

                            <div class="user-role">
                                Pelanggan
                            </div>
                        </div>

                    </div>

                    <button type="button" class="sidebar-logout" onclick="openCustomerLogoutModal()">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>
                @else
                    <a href="{{ route('login') }}" class="sidebar-login">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Login
                    </a>
                @endauth

            </div>

        </aside>

        <!-- ================= MAIN WRAPPER ================= -->

        <div class="main-wrapper">

            <!-- ================= TOPBAR ================= -->

            <header class="topbar">

                <button type="button" class="mobile-menu" onclick="toggleSidebar()" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>

                <div class="topbar-heading">

                    <div class="topbar-title">
                        {{ $pageTitles[$currentMenu] ?? 'Dashboard' }}
                    </div>

                    <div class="topbar-description">
                        {{ $pageDescriptions[$currentMenu] ?? '' }}
                    </div>

                </div>

                @if ($menu === 'products' || request()->routeIs('products.index'))
                    <form action="{{ route('products.index') }}" method="GET" class="search-box">
                        <span class="search-icon">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" name="search" placeholder="Cari pizza favorit kamu..."
                            value="{{ request('search') }}">
                    </form>
                @endif

                <div class="topbar-actions">

                    <a href="{{ route('cart.index') }}" class="cart-button" aria-label="Keranjang">

                        <i class="bi bi-cart3"></i>

                        @auth
                            @php
                                $cartCount = session('cart') ? collect(session('cart'))->sum('quantity') : 0;
                            @endphp

                            @if ($cartCount > 0)
                                <span class="cart-badge">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        @endauth

                    </a>

                    @guest
                        <a href="{{ route('login') }}" class="login-button">
                            Login
                        </a>
                    @else
                        @if ($menu === 'profile')
                            <button type="button" class="btn-saya" onclick="openCustomerLogoutModal()">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>
                            </button>
                        @else
                            <a href="{{ route('dashboard', ['menu' => 'profile']) }}" class="btn-saya">
                                <i class="bi bi-person-circle"></i>
                                <span>Saya</span>
                            </a>
                        @endif
                    @endguest

                </div>

            </header>

            <!-- ================= CONTENT ================= -->

            <main class="content">

                @if (session('success'))
                    <div style="margin-bottom: 18px; padding: 14px 18px; border-radius: 12px; background: #eaf8ef; border: 1px solid #bfe6cd; color: #16794c; display: flex; align-items: center; gap: 10px; font-weight: 600;">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div style="margin-bottom: 18px; padding: 14px 18px; border-radius: 12px; background: #fff0f0; border: 1px solid #f5c2c2; color: #a81c1c; display: flex; align-items: center; gap: 10px; font-weight: 600;">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($menu === 'home')

                    @guest

                        <section class="landing-preview">

                            <div class="landing-content">

                                <div class="landing-badge">
                                    🍕 Fresh • Hot • Delicious
                                </div>

                                <h1 class="landing-title">
                                    Selamat Datang di
                                    <span>PizzaMozza!</span>
                                </h1>

                                <p class="landing-description">
                                    Nikmati pizza lezat dengan bahan berkualitas,
                                    topping melimpah, dan rasa yang bikin ingin pesan lagi.
                                </p>

                                <div class="landing-actions">

                                    <a href="{{ route('products.index') }}" class="btn-primary">
                                        Lihat Produk
                                    </a>

                                    <a href="{{ route('register') }}" class="btn-secondary">
                                        Daftar Sekarang
                                    </a>

                                </div>

                            </div>

                            <div class="landing-visual">
                                🍕
                            </div>

                        </section>
                    @else
                        @php
                            $customerName = trim((string) auth()->user()->name);

                            if (filter_var($customerName, FILTER_VALIDATE_EMAIL)) {
                                $customerName = explode('@', $customerName)[0];
                                $customerName = preg_replace('/[0-9._-]+/', ' ', $customerName);
                                $customerName = ucwords(trim($customerName));
                            }
                        @endphp

                        <h1 class="page-title">
                            Halo, {{ $customerName ?: 'Pelanggan' }} 👋
                        </h1>

                        <p class="page-subtitle">
                            Selamat datang kembali di PizzaMozza.
                        </p>

                        <section class="customer-banner" aria-label="Promo PizzaMozza untuk pelanggan">
                            <div class="customer-banner-content">
                                <h2 class="customer-banner-title">
                                    Lapar? <span>Pizza Favoritmu Menanti!</span>
                                </h2>

                                <p class="customer-banner-description">
                                    Nikmati pizza lezat dengan bahan berkualitas dan topping pilihan.
                                    Pesan dengan mudah, praktis, dan nikmati layanan PizzaMozza!
                                </p>

                                <a href="{{ route('products.index') }}" class="customer-banner-button">
                                    Pesan Sekarang <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>

                            <img class="customer-banner-image"
                                src="{{ asset('images/pizza-banner.jpg') }}"
                                alt="Pizza hangat dengan topping lezat"
                                onerror="this.style.display='none'">
                        </section>

                        <section class="dashboard-summary">

                            <a href="{{ route('dashboard') }}?menu=orders" class="summary-card">
                                <div>
                                    <span class="summary-label">Total Pesanan</span>
                                    <div class="summary-value">
                                        {{ $allOrders->count() }}
                                    </div>
                                </div>

                                <div class="summary-icon">
                                    <i class="bi bi-cart-check"></i>
                                </div>
                            </a>

                            <a href="{{ route('dashboard') }}?menu=orders" class="summary-card">
                                <div>
                                    <span class="summary-label">Sedang Diproses</span>
                                    <div class="summary-value">
                                        {{ $processingCount }}
                                    </div>
                                </div>

                                <div class="summary-icon">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                            </a>

                            <a href="{{ route('dashboard') }}?menu=orders&filter=unrated" class="summary-card">
                                <div>
                                    <span class="summary-label">Perlu Dinilai</span>

                                    <div class="summary-value">
                                        {{ $unratedCount }}
                                    </div>
                                </div>

                                <div class="summary-icon">
                                    <i class="bi bi-star-fill"></i>
                                </div>
                            </a>

                            <a href="{{ route('dashboard') }}?menu=orders" class="summary-card">
                                <div>
                                    <span class="summary-label">Menunggu Pembayaran</span>
                                    <div class="summary-value">
                                        {{ $pendingCount }}
                                    </div>
                                </div>

                                <div class="summary-icon">
                                    <i class="bi bi-wallet2"></i>
                                </div>
                            </a>

                        </section>

                        <!-- MENU CEPAT -->

                        <section class="section">

                            <div class="section-header">
                                <h2 class="section-title">Menu Cepat</h2>
                            </div>

                            <div class="quick-grid">

                                <a href="{{ route('dashboard') }}?menu=orders" class="quick-card orange">

                                    <div class="quick-icon">
                                        <i class="bi bi-cart-fill"></i>
                                    </div>

                                    <div>
                                        <h3>Pesanan Saya</h3>
                                        <p>Lihat pesanan yang sedang berlangsung.</p>
                                    </div>

                                    <span class="quick-arrow">›</span>

                                </a>

                                <a href="{{ route('dashboard') }}?menu=profile" class="quick-card blue">

                                    <div class="quick-icon">
                                        <i class="bi bi-person-fill"></i>
                                    </div>

                                    <div>
                                        <h3>Akun Saya</h3>
                                        <p>Kelola informasi akun kamu.</p>
                                    </div>

                                    <span class="quick-arrow">›</span>

                                </a>

                                <a href="{{ route('dashboard') }}?menu=profile" class="quick-card green">

                                    <div class="quick-icon">
                                        <i class="bi bi-geo-alt-fill"></i>
                                    </div>

                                    <div>
                                        <h3>Alamat Saya</h3>
                                        <p>Periksa alamat pengiriman.</p>
                                    </div>

                                    <span class="quick-arrow">›</span>

                                </a>

                                <div class="quick-card purple" onclick="openDeliveryModal()" role="button"
                                    tabindex="0"
                                    onkeydown="if(event.key==='Enter'||event.key===' ') openDeliveryModal()">

                                    <div class="quick-icon">
                                        <i class="bi bi-scooter"></i>
                                    </div>

                                    <div>
                                        <h3>Info Pengantaran</h3>
                                        <p>Cek area & tarif ongkir delivery.</p>
                                    </div>

                                    <span class="quick-arrow">›</span>

                                </div>

                            </div>

                        </section>

                        <!-- PESANAN TERBARU -->

                        <section class="section">

                            <div class="section-header">

                                <h2 class="section-title">
                                    Pesanan Terbaru
                                </h2>

                                <a href="{{ route('dashboard') }}?menu=orders" class="section-link">
                                    Lihat Semua →
                                </a>

                            </div>

                            <div class="latest-orders-card">

                                <table class="latest-orders-table">

                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>Tanggal</th>
                                            <th>Total Pembayaran</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @forelse($latestOrders as $order)
                                            @php
                                                $firstItem = $order->items->first();
                                                $firstProduct = $firstItem?->product;

                                                $orderImgFile = $firstProduct
                                                    ? $firstProduct->image ??
                                                        ($firstProduct->gambar ?? ($firstProduct->foto ?? null))
                                                    : null;
                                                $orderImgFile = $orderImgFile ? ltrim($orderImgFile, '/') : null;

                                                $orderCandidates = $orderImgFile
                                                    ? [
                                                        'storage/' . $orderImgFile,
                                                        'image/' . $orderImgFile,
                                                        'images/' . $orderImgFile,
                                                        'uploads/' . $orderImgFile,
                                                        $orderImgFile,
                                                    ]
                                                    : [];

                                                $resolvedOrderImage = null;
                                                foreach ($orderCandidates as $path) {
                                                    if (file_exists(public_path($path))) {
                                                        $resolvedOrderImage = asset($path);
                                                        break;
                                                    }
                                                }
                                            @endphp

                                            <tr>

                                                <td>
                                                    <div class="order-product">

                                                        @if ($resolvedOrderImage)
                                                            <img src="{{ $resolvedOrderImage }}"
                                                                alt="{{ $firstProduct->name }}"
                                                                onerror="this.style.display='none'; this.insertAdjacentHTML('afterend', '<span style=\'font-size:28px\'>🍕</span>');">
                                                        @else
                                                            <span style="font-size:28px">
                                                                🍕
                                                            </span>
                                                        @endif

                                                        <span>
                                                            {{ $firstProduct?->name ?? 'Pesanan #' . $order->id }}
                                                        </span>

                                                    </div>
                                                </td>

                                                <td>
                                                    {{ $order->created_at?->format('d M Y') ?? '-' }}
                                                </td>

                                                <td>
                                                    Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                                                </td>

                                                <td>
                                                    <a class="order-action"
                                                        href="{{ route('customer.orders.show', $order->id) }}">
                                                        Lihat Pesanan
                                                    </a>
                                                </td>

                                            </tr>

                                        @empty

                                            <tr>
                                                <td colspan="4" class="order-empty">
                                                    Belum ada pesanan.
                                                </td>
                                            </tr>
                                        @endforelse

                                    </tbody>

                                </table>

                            </div>

                        </section>

                    @endguest

                    <!-- PRODUK BEST SELLER -->

                    <section class="section">

                        <div class="section-header">

                            <h2 class="section-title">
                                Produk Best Seller
                            </h2>

                            <a href="{{ route('products.index') }}" class="section-link">
                                Lihat Semua →
                            </a>

                        </div>

                        @if (isset($products) && $products->count())

                            <div class="product-grid">

                                @foreach ($products as $product)
                                    @php
                                        $imgFile = $product->image ?? ($product->gambar ?? ($product->foto ?? null));
                                        $imgFile = $imgFile ? ltrim($imgFile, '/') : null;

                                        $candidates = $imgFile
                                            ? [
                                                'storage/' . $imgFile,
                                                'image/' . $imgFile,
                                                'images/' . $imgFile,
                                                'uploads/' . $imgFile,
                                                $imgFile,
                                            ]
                                            : [];

                                        $resolvedImage = null;
                                        foreach ($candidates as $path) {
                                            if (file_exists(public_path($path))) {
                                                $resolvedImage = asset($path);
                                                break;
                                            }
                                        }

                                        if (!$resolvedImage && $imgFile && str_starts_with($imgFile, 'http')) {
                                            $resolvedImage = $imgFile;
                                        }

                                        $price = $product->variants->min('price') ?? ($product->price ?? 0);
                                    @endphp

                                    <div class="product-card">

                                        @if (strtolower(trim($product->name ?? '')) === 'cheese volcano')
                                            <span class="best-seller-badge">
                                                <i class="bi bi-trophy-fill"></i> Best Seller
                                            </span>
                                        @endif

                                        <div class="product-image">
                                            @if ($resolvedImage)
                                                <img src="{{ $resolvedImage }}" alt="{{ $product->name }}"
                                                    onerror="this.style.display='none'; this.insertAdjacentHTML('afterend', '<div class=\'product-placeholder\'>🍕</div>');">
                                            @else
                                                <div class="product-placeholder">
                                                    🍕
                                                </div>
                                            @endif
                                        </div>

                                        <div class="product-info">

                                            <div class="product-name">
                                                {{ $product->name }}
                                            </div>

                                            <div class="product-price">
                                                Rp {{ number_format($price, 0, ',', '.') }}
                                            </div>

                                            <a href="{{ route('products.show', $product) }}" class="product-button">
                                                Lihat Produk
                                            </a>

                                        </div>

                                    </div>
                                @endforeach

                            </div>
                        @else
                            <div class="empty-state">

                                <div class="empty-icon">🍕</div>

                                <h3>Produk belum tersedia</h3>

                                <p>
                                    Silakan cek halaman produk untuk melihat menu PizzaMozza.
                                </p>

                                <a href="{{ route('products.index') }}" class="btn-primary">
                                    Lihat Produk
                                </a>

                            </div>

                        @endif

                    </section>

                @elseif ($menu === 'products')

                    <section class="section">

                        <div class="section-header">
                            <div>
                                <h1 class="page-title" style="margin-bottom: 4px;">
                                    Menu PizzaMozza 🍕
                                </h1>
                                <p class="page-subtitle" style="margin-bottom: 0;">
                                    @if (request('search'))
                                        Menampilkan hasil pencarian untuk "<strong>{{ request('search') }}</strong>"
                                    @else
                                        Pilih pizza favoritmu dengan berbagai varian ukuran & topping lezat.
                                    @endif
                                </p>
                            </div>

                            @if (request('search'))
                                <a href="{{ route('products.index') }}" class="btn-secondary">
                                    Reset Pencarian
                                </a>
                            @endif
                        </div>

                        @if (isset($products) && $products->count())

                            <div class="product-grid" style="margin-top: 22px;">

                                @foreach ($products as $product)
                                    @php
                                        $imgFile = $product->image ?? ($product->gambar ?? ($product->foto ?? null));
                                        $imgFile = $imgFile ? ltrim($imgFile, '/') : null;

                                        $candidates = $imgFile
                                            ? [
                                                'storage/' . $imgFile,
                                                'image/' . $imgFile,
                                                'images/' . $imgFile,
                                                'uploads/' . $imgFile,
                                                $imgFile,
                                            ]
                                            : [];

                                        $resolvedImage = null;
                                        foreach ($candidates as $path) {
                                            if (file_exists(public_path($path))) {
                                                $resolvedImage = asset($path);
                                                break;
                                            }
                                        }

                                        if (!$resolvedImage && $imgFile && str_starts_with($imgFile, 'http')) {
                                            $resolvedImage = $imgFile;
                                        }

                                        $price = $product->variants->min('price') ?? ($product->price ?? 0);
                                    @endphp

                                    <div class="product-card">

                                        @if (strtolower(trim($product->name ?? '')) === 'cheese volcano')
                                            <span class="best-seller-badge">
                                                <i class="bi bi-trophy-fill"></i> Best Seller
                                            </span>
                                        @endif

                                        <div class="product-image">
                                            @if ($resolvedImage)
                                                <img src="{{ $resolvedImage }}" alt="{{ $product->name }}"
                                                    onerror="this.style.display='none'; this.insertAdjacentHTML('afterend', '<div class=\'product-placeholder\'>🍕</div>');">
                                            @else
                                                <div class="product-placeholder">
                                                    🍕
                                                </div>
                                            @endif
                                        </div>

                                        <div class="product-info">

                                            <div class="product-name">
                                                {{ $product->name }}
                                            </div>

                                            <div class="product-price">
                                                Rp {{ number_format($price, 0, ',', '.') }}
                                            </div>

                                            <a href="{{ route('products.show', $product) }}" class="product-button">
                                                Pesan Sekarang
                                            </a>

                                        </div>

                                    </div>
                                @endforeach

                            </div>
                        @else
                            <div class="empty-state" style="margin-top: 22px;">

                                <div class="empty-icon">🍕</div>

                                <h3>Produk tidak ditemukan</h3>

                                <p>
                                    @if (request('search'))
                                        Tidak ada menu yang cocok dengan kata kunci "{{ request('search') }}".
                                    @else
                                        Belum ada menu pizza yang tersedia saat ini.
                                    @endif
                                </p>

                                @if (request('search'))
                                    <a href="{{ route('products.index') }}" class="btn-primary">
                                        Lihat Semua Menu
                                    </a>
                                @endif

                            </div>
                        @endif

                    </section>

                @elseif($menu === 'orders')
                    <style>
                        .my-orders {
                            width: 100%;
                        }

                        .orders-stat-grid {
                            display: grid;
                            grid-template-columns: repeat(3, minmax(0, 1fr));
                            gap: 16px;
                            margin-bottom: 22px;
                        }

                        .orders-stat {
                            background: white;
                            border: 1px solid #eee;
                            border-radius: 14px;
                            padding: 20px;
                            display: flex;
                            align-items: center;
                            gap: 15px;
                            box-shadow: 0 4px 15px rgba(0, 0, 0, .025);
                        }

                        .orders-stat-icon {
                            width: 48px;
                            height: 48px;
                            border-radius: 12px;
                            display: grid;
                            place-items: center;
                            font-size: 21px;
                            flex-shrink: 0;
                        }

                        .orders-stat-icon.red {
                            background: #fff0ed;
                            color: #941919;
                        }

                        .orders-stat-icon.orange {
                            background: #fff4df;
                            color: #d58a13;
                        }

                        .orders-stat-icon.gold {
                            background: #fff7e6;
                            color: #d97706;
                        }

                        .orders-stat-number {
                            font-size: 23px;
                            font-weight: 800;
                            color: #292929;
                        }

                        .orders-stat-label {
                            font-size: 12.5px;
                            color: #888;
                            margin-top: 3px;
                        }

                        .orders-filter-tabs {
                            display: flex;
                            align-items: center;
                            gap: 10px;
                            margin-bottom: 18px;
                            flex-wrap: wrap;
                        }

                        .filter-tab-btn {
                            display: inline-flex;
                            align-items: center;
                            gap: 7px;
                            padding: 9px 16px;
                            border-radius: 999px;
                            border: 1px solid #e6d6ca;
                            background: #ffffff;
                            color: #5c4840;
                            font-size: 13.5px;
                            font-weight: 600;
                            transition: all .2s ease;
                        }

                        .filter-tab-btn:hover {
                            border-color: #941919;
                            color: #941919;
                        }

                        .filter-tab-btn.active {
                            background: #941919;
                            border-color: #941919;
                            color: #ffffff;
                        }

                        .filter-tab-badge {
                            padding: 2px 8px;
                            border-radius: 999px;
                            font-size: 11.5px;
                            font-weight: 700;
                            background: rgba(245, 158, 11, 0.18);
                            color: #b45309;
                        }

                        .filter-tab-btn.active .filter-tab-badge {
                            background: rgba(255, 255, 255, 0.22);
                            color: #ffffff;
                        }

                        .orders-list {
                            display: flex;
                            flex-direction: column;
                            gap: 16px;
                        }

                        .order-card-modern {
                            background: white;
                            border: 1px solid #eee;
                            border-radius: 14px;
                            overflow: hidden;
                            box-shadow: 0 4px 15px rgba(0, 0, 0, .025);
                            transition: .2s;
                        }

                        .order-card-modern:hover {
                            border-color: #e2b5aa;
                            box-shadow: 0 7px 20px rgba(148, 25, 25, .07);
                        }

                        .order-card-header {
                            display: flex;
                            align-items: center;
                            justify-content: space-between;
                            gap: 14px;
                            padding: 16px 20px;
                            border-bottom: 1px solid #f4ebe4;
                            background: #fffdfb;
                            flex-wrap: wrap;
                        }

                        .order-card-header-left {
                            display: flex;
                            align-items: center;
                            gap: 12px;
                            flex-wrap: wrap;
                        }

                        .order-card-number {
                            font-size: 16px;
                            font-weight: 800;
                            color: #292929;
                        }

                        .order-card-date {
                            color: #888;
                            font-size: 12px;
                        }

                        .order-card-header-right {
                            display: flex;
                            align-items: center;
                            gap: 14px;
                        }

                        .order-card-price {
                            font-size: 16px;
                            font-weight: 800;
                            color: #941919;
                            white-space: nowrap;
                        }

                        .order-detail-button {
                            display: inline-flex;
                            align-items: center;
                            gap: 7px;
                            padding: 8px 14px;
                            border: 1px solid #941919;
                            border-radius: 8px;
                            color: #941919;
                            font-size: 12px;
                            font-weight: 700;
                            transition: .2s;
                        }

                        .order-detail-button:hover {
                            background: #941919;
                            color: white;
                        }

                        .order-items-stack {
                            display: flex;
                            flex-direction: column;
                        }

                        .order-item-row {
                            display: flex;
                            align-items: center;
                            justify-content: space-between;
                            gap: 18px;
                            padding: 16px 20px;
                            border-bottom: 1px dashed #f0e4db;
                            flex-wrap: wrap;
                        }

                        .order-item-row:last-child {
                            border-bottom: none;
                        }

                        .order-product-info {
                            display: flex;
                            align-items: center;
                            gap: 13px;
                            min-width: 220px;
                            flex: 1;
                        }

                        .order-product-image {
                            width: 64px;
                            height: 64px;
                            object-fit: cover;
                            border-radius: 11px;
                            background: #fff0ed;
                            flex-shrink: 0;
                        }

                        .order-product-placeholder {
                            width: 64px;
                            height: 64px;
                            border-radius: 11px;
                            background: #fff0ed;
                            color: #941919;
                            display: grid;
                            place-items: center;
                            font-size: 22px;
                            flex-shrink: 0;
                        }

                        .order-product-name {
                            font-size: 14.5px;
                            font-weight: 700;
                            color: #292929;
                            margin-bottom: 4px;
                        }

                        .order-product-count {
                            font-size: 12.5px;
                            color: #888;
                        }

                        .inline-review-side {
                            flex: 1.4;
                            min-width: 290px;
                            max-width: 540px;
                            padding: 10px 14px;
                            border-radius: 11px;
                            background: #fffaf3;
                            border: 1px solid #ecdcd0;
                        }

                        .inline-review-form {
                            display: flex;
                            align-items: center;
                            gap: 10px;
                            flex-wrap: wrap;
                        }

                        .inline-review-input {
                            flex: 1;
                            min-width: 165px;
                            height: 36px;
                            padding: 0 11px;
                            border-radius: 8px;
                            border: 1px solid #e2d1c5;
                            font-size: 13.5px;
                            background: #ffffff;
                            color: #34241f;
                            outline: none;
                        }

                        .inline-review-input:focus {
                            border-color: #941919;
                        }

                        .inline-review-submit {
                            height: 36px;
                            padding: 0 16px;
                            border: none;
                            border-radius: 8px;
                            background: #941919;
                            color: #ffffff;
                            font-size: 13.5px;
                            font-weight: 600;
                            cursor: pointer;
                            transition: background .2s ease;
                        }

                        .inline-review-submit:hover {
                            background: #b52d2d;
                        }

                        .order-status-badge {
                            display: inline-flex;
                            align-items: center;
                            gap: 6px;
                            padding: 6px 11px;
                            border-radius: 20px;
                            font-size: 11px;
                            font-weight: 700;
                            white-space: nowrap;
                        }

                        .status-pending {
                            background: #fff1c9;
                            color: #9b6b00;
                        }

                        .status-processing {
                            background: #e6f2ff;
                            color: #2773ad;
                        }

                        .status-shipped {
                            background: #fff0d7;
                            color: #a96500;
                        }

                        .status-completed {
                            background: #dcfce7;
                            color: #15803d;
                        }

                        .status-cancelled {
                            background: #fee2e2;
                            color: #b42318;
                        }

                        .order-cancel-info {
                            margin: 0 20px 17px;
                            padding: 12px 15px;
                            border-left: 4px solid #dc3545;
                            background: #fff1f1;
                            border-radius: 8px;
                            color: #7f1d1d;
                            font-size: 12.5px;
                            line-height: 1.7;
                            overflow-wrap: anywhere;
                        }

                        .order-cancel-info strong {
                            color: #b42318;
                        }

                        .orders-empty {
                            text-align: center;
                            background: white;
                            padding: 55px 20px;
                            border: 1px solid #eee;
                            border-radius: 15px;
                        }

                        .orders-empty-icon {
                            width: 75px;
                            height: 75px;
                            border-radius: 50%;
                            background: #fff0ed;
                            color: #941919;
                            display: grid;
                            place-items: center;
                            font-size: 32px;
                            margin: 0 auto 18px;
                        }

                        .orders-empty h3 {
                            font-size: 18px;
                            margin: 0 0 8px;
                            color: #292929;
                        }

                        .orders-empty p {
                            font-size: 13px;
                            color: #888;
                            margin: 0 0 20px;
                        }

                        .orders-shop-button {
                            display: inline-flex;
                            align-items: center;
                            gap: 8px;
                            padding: 11px 20px;
                            border-radius: 8px;
                            background: #941919;
                            color: white;
                            font-size: 13px;
                            font-weight: 700;
                            text-decoration: none;
                        }

                        @media(max-width: 650px) {
                            .orders-stat-grid {
                                grid-template-columns: 1fr;
                                gap: 10px;
                            }

                            .orders-stat {
                                padding: 14px;
                            }

                            .inline-review-side {
                                max-width: 100%;
                                width: 100%;
                            }
                        }
                    </style>

                    @auth
                        @php
                            $activeFilter = request('filter', 'all');

                            $totalPesanan = $allOrders->count();

                            $totalDiproses = $allOrders->filter(function ($item) {
                                return strtolower((string) $item->status) === 'processing';
                            })->count();

                            $displayedOrders = $activeFilter === 'unrated'
                                ? $allOrders->filter(function ($order) use ($userReviewsByOrder) {
                                    if (strtolower((string) $order->status) !== 'completed') {
                                        return false;
                                    }
                                    $reviewedIds = ($userReviewsByOrder->get($order->id) ?? collect())
                                        ->pluck('product_id')
                                        ->toArray();

                                    return ($order->items ?? collect())
                                        ->contains(fn($item) => !in_array($item->product_id, $reviewedIds));
                                })
                                : $allOrders;
                        @endphp

                        <div class="my-orders">

                            <div class="orders-stat-grid">
                                <div class="orders-stat">
                                    <div class="orders-stat-icon red">
                                        <i class="bi bi-bag-check"></i>
                                    </div>
                                    <div>
                                        <div class="orders-stat-number">{{ $totalPesanan }}</div>
                                        <div class="orders-stat-label">Total Pesanan</div>
                                    </div>
                                </div>

                                <div class="orders-stat">
                                    <div class="orders-stat-icon orange">
                                        <i class="bi bi-clock-history"></i>
                                    </div>
                                    <div>
                                        <div class="orders-stat-number">{{ $totalDiproses }}</div>
                                        <div class="orders-stat-label">Sedang Diproses</div>
                                    </div>
                                </div>

                                <div class="orders-stat">
                                    <div class="orders-stat-icon gold">
                                        <i class="bi bi-star-fill"></i>
                                    </div>
                                    <div>
                                        <div class="orders-stat-number">{{ $unratedCount }}</div>
                                        <div class="orders-stat-label">Perlu Dinilai</div>
                                    </div>
                                </div>
                            </div>

                            <div class="orders-filter-tabs">
                                <a href="{{ route('dashboard') }}?menu=orders"
                                    class="filter-tab-btn {{ $activeFilter !== 'unrated' ? 'active' : '' }}">
                                    <span>Semua Pesanan</span>
                                </a>

                                <a href="{{ route('dashboard') }}?menu=orders&filter=unrated"
                                    class="filter-tab-btn {{ $activeFilter === 'unrated' ? 'active' : '' }}">
                                    <i class="bi bi-star-fill"></i>
                                    <span>Perlu Dinilai</span>
                                    @if ($unratedCount > 0)
                                        <span class="filter-tab-badge">{{ $unratedCount }}</span>
                                    @endif
                                </a>
                            </div>

                            @if ($displayedOrders->count())
                                <div class="orders-list">

                                    @foreach ($displayedOrders as $order)
                                        @php
                                            $status = strtolower((string) $order->status);

                                            $statusClass = match ($status) {
                                                'pending' => 'status-pending',
                                                'processing' => 'status-processing',
                                                'shipped' => 'status-shipped',
                                                'completed' => 'status-completed',
                                                'cancelled' => 'status-cancelled',
                                                default => 'status-pending',
                                            };

                                            $statusLabel = match ($status) {
                                                'pending' => 'Menunggu',
                                                'processing' => 'Diproses',
                                                'shipped' => 'Dikirim',
                                                'completed' => 'Selesai',
                                                'cancelled' => 'Dibatalkan',
                                                default => ucfirst($status),
                                            };

                                            $orderReviews = ($userReviewsByOrder->get($order->id) ?? collect())
                                                ->keyBy('product_id');
                                        @endphp

                                        <div class="order-card-modern">

                                            <div class="order-card-header">
                                                <div class="order-card-header-left">
                                                    <span class="order-card-number">
                                                        #PM{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
                                                    </span>

                                                    <span class="order-card-date">
                                                        <i class="bi bi-calendar3"></i>
                                                        {{ $order->created_at?->format('d M Y, H:i') ?? '-' }}
                                                    </span>

                                                    <span class="order-status-badge {{ $statusClass }}">
                                                        {{ $statusLabel }}
                                                    </span>
                                                </div>

                                                <div class="order-card-header-right">
                                                    <span class="order-card-price">
                                                        Rp{{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                                                    </span>

                                                    <a href="{{ route('customer.orders.show', $order->id) }}"
                                                        class="order-detail-button">
                                                        Detail
                                                        <i class="bi bi-arrow-right"></i>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="order-items-stack">
                                                @foreach ($order->items as $item)
                                                    @php
                                                        $itemProduct = $item->product;
                                                        $itemImg = $itemProduct?->image ?? null;
                                                        $existingReview = $itemProduct ? $orderReviews->get($itemProduct->id) : null;
                                                    @endphp

                                                    <div class="order-item-row">
                                                        <div class="order-product-info">
                                                            @if ($itemImg && file_exists(public_path('image/' . ltrim($itemImg, '/'))))
                                                                <img
                                                                    src="{{ asset('image/' . ltrim($itemImg, '/')) }}"
                                                                    alt="{{ $itemProduct->name }}"
                                                                    class="order-product-image">
                                                            @elseif ($itemImg && file_exists(public_path('storage/' . ltrim($itemImg, '/'))))
                                                                <img
                                                                    src="{{ asset('storage/' . ltrim($itemImg, '/')) }}"
                                                                    alt="{{ $itemProduct->name }}"
                                                                    class="order-product-image">
                                                            @else
                                                                <div class="order-product-placeholder">
                                                                    <i class="fa-solid fa-pizza-slice"></i>
                                                                </div>
                                                            @endif

                                                            <div>
                                                                <div class="order-product-name">
                                                                    {{ $itemProduct->name ?? 'Produk tidak ditemukan' }}
                                                                </div>

                                                                <div class="order-product-count">
                                                                    Qty: {{ $item->quantity }} item
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- BINTANG & ULASAN LANGSUNG DI SAMPING PRODUK UNTUK PESANAN SELESAI --}}
                                                        @if ($status === 'completed' && $itemProduct)
                                                            <div class="inline-review-side">
                                                                @if ($existingReview)
                                                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap;">
                                                                        <div style="display: flex; align-items: center; gap: 6px; font-size: 14px;">
                                                                            <span style="color: #f59e0b; letter-spacing: 1px;">
                                                                                @for ($s = 1; $s <= 5; $s++)
                                                                                    <i class="bi {{ $s <= $existingReview->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                                                                @endfor
                                                                            </span>
                                                                            <strong style="font-size: 12.5px; color: #16834c;">Sudah Dinilai</strong>
                                                                        </div>
                                                                    </div>
                                                                    @if ($existingReview->comment)
                                                                        <p style="margin: 5px 0 0; font-size: 13px; color: #6e5f57; font-style: italic;">
                                                                            "{{ $existingReview->comment }}"
                                                                        </p>
                                                                    @endif
                                                                @else
                                                                    <form action="{{ route('reviews.store') }}" method="POST" class="inline-review-form">
                                                                        @csrf
                                                                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                                                                        <input type="hidden" name="product_id" value="{{ $itemProduct->id }}">

                                                                         {{-- 5 Bintang Interaktif --}}
<div class="star-rating-wrap">
    <div class="star-rating-group">
        @for ($star = 5; $star >= 1; $star--)
            <input
                type="radio"
                id="star-{{ $order->id }}-{{ $itemProduct->id }}-{{ $star }}"
                name="rating"
                value="{{ $star }}"
                required
                style="display: none;"
                onchange="updateRatingText(this, {{ $star }})"
            >
            <label
                for="star-{{ $order->id }}-{{ $itemProduct->id }}-{{ $star }}"
                title="{{ $star }} Bintang"
            >
                <i class="bi bi-star-fill"></i>
            </label>
        @endfor
    </div>
    <span class="star-rating-label-text">Pilih bintang</span>
</div>

                                                                        {{-- Input Ulasan --}}
                                                                        <input
                                                                            type="text"
                                                                            name="comment"
                                                                            class="inline-review-input"
                                                                            placeholder="Tulis ulasan produk ini..."
                                                                        >

                                                                        {{-- Tombol Kirim --}}
                                                                        <button type="submit" class="inline-review-submit">
                                                                            Kirim
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>

                                            @if ($status === 'cancelled' && $order->cancellation_reason)
                                                <div class="order-cancel-info">
                                                    <strong>
                                                        <i class="bi bi-exclamation-circle-fill"></i>
                                                        Alasan Pembatalan:
                                                    </strong>
                                                    {{ $order->cancellation_reason }}
                                                </div>
                                            @endif

                                        </div>
                                    @endforeach

                                </div>
                            @else
                                <div class="orders-empty">
                                    <div class="orders-empty-icon">
                                        <i class="bi {{ $activeFilter === 'unrated' ? 'bi-star' : 'bi-bag-x' }}"></i>
                                    </div>

                                    <h3>{{ $activeFilter === 'unrated' ? 'Semua Pesanan Sudah Dinilai!' : 'Belum Ada Pesanan' }}</h3>

                                    <p>
                                        {{ $activeFilter === 'unrated'
                                            ? 'Terima kasih sudah memberikan penilaian untuk pesananmu.'
                                            : 'Kamu belum melakukan transaksi. Yuk, pesan pizza favoritmu!' }}
                                    </p>

                                    <a href="{{ $activeFilter === 'unrated' ? route('dashboard') . '?menu=orders' : route('products.index') }}" class="orders-shop-button">
                                        <i class="bi {{ $activeFilter === 'unrated' ? 'bi-list-ul' : 'bi-cart' }}"></i>
                                        {{ $activeFilter === 'unrated' ? 'Lihat Semua Pesanan' : 'Mulai Belanja' }}
                                    </a>
                                </div>
                            @endif

                        </div>
                    @else
                        <div class="empty-state">

                            <div class="empty-icon">🔐</div>

                            <h3>Silakan Login</h3>

                            <p>Login terlebih dahulu untuk melihat pesanan.</p>

                            <a href="{{ route('login') }}" class="btn-primary">
                                Login
                            </a>

                        </div>
                    @endauth

                @elseif($menu === 'profile')
                    @auth

                        <div class="profile-card">

                            <div class="profile-header">

                                <div class="profile-avatar">
                                    @if ($userFotoUrl)
                                        <img src="{{ $userFotoUrl }}" alt="Foto profil"
                                            onerror="this.style.display='none'; this.parentElement.textContent='{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}';">
                                    @else
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    @endif
                                </div>

                                <div>

                                    <div class="profile-name">
                                        {{ auth()->user()->name }}
                                    </div>

                                    <div class="profile-email">
                                        {{ auth()->user()->email }}
                                    </div>

                                </div>

                            </div>

                            <div class="profile-grid">

                                <div class="profile-field">

                                    <div class="profile-label">
                                        Nama Lengkap
                                    </div>

                                    <div class="profile-value">
                                        {{ auth()->user()->name }}
                                    </div>

                                </div>

                                <div class="profile-field">

                                    <div class="profile-label">
                                        Email
                                    </div>

                                    <div class="profile-value">
                                        {{ auth()->user()->email }}
                                    </div>

                                </div>

                                <div class="profile-field">

                                    <div class="profile-label">
                                        Nomor Telepon
                                    </div>

                                    <div class="profile-value">
                                        {{ auth()->user()->no_hp ?: '-' }}
                                    </div>

                                </div>

                                <div class="profile-field">

                                    <div class="profile-label">
                                        Role
                                    </div>

                                    <div class="profile-value">
                                        Pelanggan
                                    </div>

                                </div>

                                <div class="profile-field" style="grid-column:1/-1">

                                    <div class="profile-label" style="display:flex; justify-content:space-between; align-items:center;">
                                        <span>Daftar Alamat Pengiriman</span>
                                        <a href="{{ route('profile.edit') }}" style="color:#941919; font-size:12px; text-transform:none;">
                                            + Kelola Alamat
                                        </a>
                                    </div>

                                    @php
                                        $userAddresses = auth()->user()->addresses ?? collect();
                                    @endphp

                                    @if ($userAddresses->count())
                                        <div style="display:flex; flex-direction:column; gap:10px; margin-top:8px;">
                                            @foreach ($userAddresses as $addr)
                                                <div style="padding:12px 14px; border-radius:10px; background:#ffffff; border:1px solid {{ $addr->is_primary ? '#941919' : '#ead9cc' }};">
                                                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
                                                        <strong style="font-size:14.5px; color:#34241f;">{{ $addr->label }}</strong>
                                                        @if ($addr->is_primary)
                                                            <span style="padding:2px 8px; border-radius:20px; background:#fdeaea; color:#941919; font-size:11px; font-weight:700;">
                                                                Utama
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div style="font-size:13.5px; color:#6e5f57; margin-bottom:3px;">
                                                        {{ $addr->recipient_name }} {{ $addr->phone ? '• ' . $addr->phone : '' }}
                                                    </div>
                                                    <div style="font-size:14.5px; color:#34241f; line-height:1.45;">
                                                        {{ $addr->address }}
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="profile-value">
                                            {{ auth()->user()->address ?: 'Alamat belum diisi.' }}
                                        </div>
                                    @endif

                                </div>

                            </div>

                            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:24px">

                                <a href="{{ route('profile.edit') }}" class="btn-primary">
                                    <i class="bi bi-pencil-square" style="margin-right: 8px;"></i>
                                    Edit Profile
                                </a>

                                <a href="{{ route('password.reset.form') }}" class="btn-primary">
                                    <i class="bi bi-key" style="margin-right: 8px;"></i>
                                    Reset Password
                                </a>

                                <a href="{{ route('dashboard') }}" class="btn-secondary">
                                    <i class="bi bi-arrow-left" style="margin-right: 8px;"></i>
                                    Kembali ke Dashboard
                                </a>

                            </div>

                        </div>
                    @else
                        <div class="empty-state">

                            <div class="empty-icon">👤</div>

                            <h3>Belum Login</h3>

                            <p>Silakan login untuk melihat akun kamu.</p>

                            <a href="{{ route('login') }}" class="btn-primary">
                                Login
                            </a>

                        </div>
                    @endauth

                @endif

            </main>

            <footer class="footer">
                © {{ date('Y') }} PizzaMozza. All Rights Reserved.
            </footer>

        </div>

    </div>

    <!-- ================= FORM LOGOUT ================= -->

    @auth
        <form action="{{ route('logout') }}" method="POST" id="customerLogoutForm">
            @csrf
        </form>
    @endauth

    <!-- ================= POPUP LOGOUT PELANGGAN ================= -->

    <div class="logout-modal" id="customerLogoutModal">

        <div class="logout-dialog" role="dialog" aria-modal="true" aria-labelledby="customerLogoutTitle">

            <div class="logout-modal-icon">
                <i class="bi bi-box-arrow-right"></i>
            </div>

            <h3 id="customerLogoutTitle">
                Keluar dari Akun?
            </h3>

            <p>
                Apakah kamu yakin ingin keluar dari akun PizzaMozza?
            </p>

            <div class="logout-modal-actions">

                <button type="button" class="cancel-logout" onclick="closeCustomerLogoutModal()">
                    Batal
                </button>

                <button type="button" class="confirm-logout" onclick="confirmCustomerLogout()">
                    Ya, Keluar
                </button>

            </div>

        </div>

    </div>

    <!-- ================= MODAL INFORMASI PENGANTARAN ================= -->

    <div class="delivery-modal" id="deliveryInfoModal">
        <div class="delivery-dialog" role="dialog" aria-modal="true" aria-labelledby="deliveryModalTitle">
            <button type="button" class="delivery-close-x" onclick="closeDeliveryModal()" aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>

            <div class="delivery-modal-icon">
                <i class="bi bi-scooter"></i>
            </div>

            <h3 id="deliveryModalTitle">Informasi Pengantaran</h3>
            <p class="delivery-subtitle">
                Ketentuan tarif delivery pesanan PizzaMozza:
            </p>

            <div class="delivery-rates">
                <div class="rate-item free">
                    <div class="rate-badge">GRATIS</div>
                    <div class="rate-detail">
                        <strong>Wilayah Pelaihari & Sekitarnya</strong>
                        <span>Free Ongkir (Rp 0) langsung ke alamatmu.</span>
                    </div>
                </div>

                <div class="rate-item paid">
                    <div class="rate-badge">Rp 10.000</div>
                    <div class="rate-detail">
                        <strong>Di Luar Wilayah Pelaihari</strong>
                        <span>Dikenakan tarif ongkir flat sebesar Rp 10.000.</span>
                    </div>
                </div>
            </div>

            <div class="delivery-note">
                <i class="bi bi-info-circle"></i>
                <span>Pastikan titik & detail alamat di menu <strong>Alamat Saya</strong> sudah benar sebelum
                    checkout.</span>
            </div>

            <button type="button" class="delivery-confirm-btn" onclick="closeDeliveryModal()">
                Mengerti
            </button>
        </div>
    </div>

    <!-- ================= JAVASCRIPT ================= -->

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');

            if (sidebar) {
                sidebar.classList.toggle('open');
            }
        }

        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const menuButton = document.querySelector('.mobile-menu');

            if (
                window.innerWidth <= 800 &&
                sidebar &&
                menuButton &&
                sidebar.classList.contains('open') &&
                !sidebar.contains(event.target) &&
                !menuButton.contains(event.target)
            ) {
                sidebar.classList.remove('open');
            }
        });

        function openCustomerLogoutModal() {
            document.getElementById('customerLogoutModal').classList.add('show');
        }

        function closeCustomerLogoutModal() {
            document.getElementById('customerLogoutModal').classList.remove('show');
        }

        function confirmCustomerLogout() {
            const logoutForm = document.getElementById('customerLogoutForm');

            if (logoutForm) {
                logoutForm.submit();
            }
        }

        const logoutModal = document.getElementById('customerLogoutModal');
        if (logoutModal) {
            logoutModal.addEventListener('click', function(event) {
                if (event.target === this) {
                    closeCustomerLogoutModal();
                }
            });
        }

        function openDeliveryModal() {
            document.getElementById('deliveryInfoModal').classList.add('show');
        }

        function closeDeliveryModal() {
            document.getElementById('deliveryInfoModal').classList.remove('show');
        }

        const deliveryModal = document.getElementById('deliveryInfoModal');
        if (deliveryModal) {
            deliveryModal.addEventListener('click', function(event) {
                if (event.target === this) {
                    closeDeliveryModal();
                }
            });
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeCustomerLogoutModal();
                closeDeliveryModal();
            }
        });
    </script>

</body>

</html>
