    <style>
        .poli-form-layout {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 900px) {
            .poli-form-layout {
                grid-template-columns: 1fr;
            }
        }

        /* ===== FORM CARD ===== */
        .poli-form-card {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            padding: 24px;
        }

        .pf-group {
            margin-bottom: 20px;
        }

        .pf-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .pf-group label span {
            color: #DC2626;
        }

        .pf-group input[type="text"] {
            width: 100%;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 13.5px;
            outline: none;
            color: #0F172A;
        }

        .pf-group input[type="text"]:focus {
            border-color: #3B82F6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .1);
        }

        .pf-error {
            display: block;
            margin-top: 6px;
            color: #DC2626;
            font-size: 12px;
        }

        .pf-hint {
            display: block;
            margin-top: 8px;
            color: #64748B;
            font-size: 12px;
            line-height: 1.5;
        }

        .pf-rupiah {
            display: flex;
            align-items: center;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 0 14px;
            background: #fff;
        }

        .pf-rupiah span {
            color: #64748B;
            font-size: 13.5px;
            font-weight: 600;
            margin-right: 6px;
        }

        .pf-rupiah input {
            border: none;
            padding: 11px 0;
            font-size: 13.5px;
            outline: none;
            flex: 1;
            color: #0F172A;
        }

        .pf-rupiah:focus-within {
            border-color: #3B82F6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .1);
        }

        /* ===== TOGGLE SWITCH ===== */
        .pf-switch {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
        }

        .pf-switch input {
            display: none;
        }

        .pf-switch-track {
            width: 44px;
            height: 24px;
            border-radius: 999px;
            background: #E2E8F0;
            position: relative;
            transition: background .15s;
            flex-shrink: 0;
        }

        .pf-switch-thumb {
            position: absolute;
            top: 2px;
            left: 2px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .25);
            transition: transform .15s;
        }

        .pf-switch input:checked+.pf-switch-track {
            background: #22C55E;
        }

        .pf-switch input:checked+.pf-switch-track .pf-switch-thumb {
            transform: translateX(20px);
        }

        .pf-switch-label {
            font-size: 13px;
            color: #334155;
        }

        .pf-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 8px;
        }

        /* ===== LIVE PREVIEW ===== */
        .poli-preview-wrap {
            position: sticky;
            top: 20px;
        }

        .pp-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #94A3B8;
            text-transform: uppercase;
            letter-spacing: .04em;
            margin-bottom: 10px;
        }

        .pp-card {
            pointer-events: none;
        }

        .pp-note {
            font-size: 12px;
            color: #94A3B8;
            margin-top: 10px;
            display: flex;
            align-items: flex-start;
            gap: 6px;
            line-height: 1.5;
        }

        /* ===== POLI CARD (dipakai preview, sama seperti index) ===== */
        .poli-card {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        .pc-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 14px;
            transition: background .15s, color .15s;
        }

        .pc-name {
            font-size: 15px;
            font-weight: 700;
            color: #0F172A;
            margin: 0 0 6px;
        }

        .pc-desc {
            font-size: 12.5px;
            color: #64748B;
            line-height: 1.5;
            margin: 0 0 16px;
            min-height: 38px;
        }

        .pc-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .pc-dokter {
            font-size: 12.5px;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .pc-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
        }

        .pc-badge-aktif {
            background: #DCFCE7;
            color: #15803D;
        }

        .pc-badge-nonaktif {
            background: #F1F5F9;
            color: #64748B;
        }

        .pc-link {
            font-size: 13px;
            font-weight: 600;
            color: #2563EB;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            padding-top: 14px;
            border-top: 1px solid #F1F5F9;
        }
    </style>