<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Hermon Baptist Church Management System" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Custom CSS Variables -->
    <style>
        :root {
            --brand-primary: #1a1a2e;
            --brand-secondary: #16213e;
            --brand-accent: #0f3460;
            --brand-text: #e5e7eb;
            --brand-subtext: #9ca3af;
            --yellow: #fbbf24;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #0d0d1b;
            color: var(--brand-text);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--brand-primary);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--brand-accent);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--yellow);
        }

        /* Utility Classes */
        .text-brand-text {
            color: var(--brand-text);
        }

        .text-brand-subtext {
            color: var(--brand-subtext);
        }

        .text-yellow {
            color: var(--yellow);
        }

        .bg-brand-primary {
            background-color: var(--brand-primary);
        }

        .bg-brand-secondary {
            background-color: var(--brand-secondary);
        }

        .bg-brand-accent {
            background-color: var(--brand-accent);
        }

        .bg-yellow {
            background-color: var(--yellow);
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 260px;
            background: var(--brand-secondary);
            padding: 1.5rem;
            overflow-y: auto;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.3);
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            text-align: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--brand-accent);
        }

        .sidebar-logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--yellow);
            text-decoration: none;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 0.875rem 1rem;
            color: var(--brand-text);
            text-decoration: none;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }

        .sidebar-menu a:hover {
            background: var(--brand-accent);
            color: var(--yellow);
            transform: translateX(5px);
        }

        .sidebar-menu a.active {
            background: var(--brand-accent);
            color: var(--yellow);
        }

        .sidebar-menu svg {
            width: 20px;
            height: 20px;
            margin-right: 0.875rem;
            stroke: currentColor;
        }

        /* Topbar Styles */
        .topbar {
            position: fixed;
            top: 0;
            left: 260px;
            right: 0;
            height: 70px;
            background: var(--brand-secondary);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.3);
            z-index: 999;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .topbar-search {
            position: relative;
        }

        .topbar-search input {
            background: var(--brand-accent);
            border: none;
            padding: 0.625rem 1rem 0.625rem 2.5rem;
            border-radius: 0.5rem;
            color: var(--brand-text);
            width: 300px;
            transition: all 0.3s;
        }

        .topbar-search input:focus {
            outline: none;
            box-shadow: 0 0 0 2px var(--yellow);
            width: 350px;
        }

        .topbar-search input::placeholder {
            color: var(--brand-subtext);
        }

        .topbar-search svg {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            stroke: var(--brand-subtext);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .topbar-icon {
            position: relative;
            background: var(--brand-accent);
            padding: 0.625rem;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            color: var(--brand-text);
        }

        .topbar-icon:hover {
            background: var(--brand-primary);
            transform: translateY(-2px);
        }

        .topbar-icon svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: white;
            font-size: 0.7rem;
            padding: 0.125rem 0.375rem;
            border-radius: 1rem;
            font-weight: bold;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: background 0.2s;
        }

        .topbar-user:hover {
            background: var(--brand-accent);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--yellow);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: var(--brand-primary);
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--brand-text);
        }

        .user-role {
            font-size: 0.75rem;
            color: var(--brand-subtext);
        }

        .main-content {
            margin-left: 260px;
            margin-top: 70px;
            padding: 2rem;
            min-height: calc(100vh - 70px);
        }

        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1100;
            background: var(--brand-secondary);
            border: none;
            color: var(--brand-text);
            padding: 0.5rem;
            border-radius: 0.5rem;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-toggle {
                display: block;
            }

            .topbar {
                left: 0;
            }

            .topbar-search input {
                width: 200px;
            }

            .topbar-search input:focus {
                width: 220px;
            }

            .user-info {
                display: none;
            }

            .main-content {
                margin-left: 0;
            }
        }

        @media (max-width: 576px) {
            .topbar {
                padding: 0 1rem;
            }

            .topbar-search {
                display: none;
            }
        }
    </style>