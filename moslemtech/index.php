<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoslemTech - 23 Teknik AI untuk Muslim</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Ultra Luxury Islamic Color Palette */
            --primary-emerald: #1B5E3F;
            --light-emerald: #2D8B6B;
            --dark-emerald: #0F3B28;
            --royal-gold: #D4AF37;
            --bright-gold: #F7DC6F;
            --dark-gold: #B7950B;
            
            /* Premium Neutrals */
            --pure-white: #FFFFFF;
            --pearl-white: #FEFEFE;
            --cream-luxury: #FFFEF9;
            --ivory: #FFFFF0;
            --platinum: #E5E4E2;
            --charcoal: #0A0A0A;
            --obsidian: #1A1A1A;
            --text-primary: #0D1117;
            --text-secondary: #2F3349;
            --text-muted: #6B7280;
            
            /* Luxury Gradients */
            --gradient-emerald-gold: linear-gradient(135deg, var(--primary-emerald) 0%, var(--royal-gold) 100%);
            --gradient-gold-shine: linear-gradient(135deg, var(--royal-gold) 0%, var(--bright-gold) 50%, var(--royal-gold) 100%);
            --gradient-emerald-deep: linear-gradient(135deg, var(--primary-emerald) 0%, var(--dark-emerald) 100%);
            --gradient-luxury-bg: linear-gradient(135deg, var(--cream-luxury) 0%, var(--pearl-white) 100%);
            
            /* Premium Shadows */
            --shadow-luxury: 0 8px 32px rgba(212, 175, 55, 0.12);
            --shadow-premium: 0 12px 48px rgba(27, 94, 63, 0.15);
            --shadow-exclusive: 0 20px 64px rgba(0, 0, 0, 0.08);
            --shadow-royal: 0 24px 80px rgba(212, 175, 55, 0.2);
            
            /* Glass Effects */
            --glass-bg: rgba(255, 255, 255, 0.85);
            --glass-border: rgba(255, 255, 255, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--gradient-luxury-bg);
            color: var(--text-primary);
            overflow-x: hidden;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Ultra Luxury Header */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            z-index: 1000;
            box-shadow: var(--shadow-luxury);
            border-bottom: 1px solid var(--glass-border);
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
        }

        .logo {
            display: flex;
            align-items: center;
            font-family: 'Amiri', serif;
            font-size: 32px;
            font-weight: 700;
            color: var(--primary-emerald);
            text-decoration: none;
            position: relative;
        }

        .logo::before {
            content: '☪';
            font-size: 28px;
            margin-right: 12px;
            background: var(--gradient-gold-shine);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(2px 2px 4px rgba(212, 175, 55, 0.3));
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {
            0%, 100% { transform: scale(1); filter: drop-shadow(2px 2px 4px rgba(212, 175, 55, 0.3)); }
            50% { transform: scale(1.1); filter: drop-shadow(4px 4px 8px rgba(212, 175, 55, 0.5)); }
        }

        .logo::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--gradient-gold-shine);
            border-radius: 2px;
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .logo:hover::after {
            transform: scaleX(1);
        }

        .nav-buttons {
            display: flex;
            gap: 16px;
        }

        .btn-chat-ai {
            padding: 14px 32px;
            background: var(--gradient-emerald-gold);
            color: var(--pure-white);
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-shadow: var(--shadow-luxury);
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-chat-ai::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.8s ease;
        }

        .btn-chat-ai:hover::before {
            left: 100%;
        }

        .btn-chat-ai:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: var(--shadow-royal);
        }

        .btn-chat-ai i {
            font-size: 18px;
            animation: pulse-icon 2s ease-in-out infinite;
        }

        @keyframes pulse-icon {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }

        /* Hero Section - Ultra Premium */
        .hero {
            padding: 160px 0 120px;
            text-align: center;
            position: relative;
            background: var(--gradient-luxury-bg);
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.08) 0%, transparent 50%);
            animation: rotate 20s linear infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 20%, rgba(27, 94, 63, 0.03) 0%, transparent 30%),
                radial-gradient(circle at 80% 80%, rgba(212, 175, 55, 0.03) 0%, transparent 30%);
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .exclusive-badge {
            display: inline-flex;
            align-items: center;
            background: var(--gradient-gold-shine);
            color: var(--charcoal);
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 14px;
            margin-bottom: 32px;
            box-shadow: var(--shadow-premium);
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
        }

        .exclusive-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.5), transparent);
            animation: shine 2s ease-in-out infinite;
        }

        @keyframes shine {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .exclusive-badge i {
            margin-right: 8px;
            font-size: 16px;
            animation: sparkle 1.5s ease-in-out infinite;
        }

        @keyframes sparkle {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.2) rotate(180deg); }
        }

        .hero h1 {
            font-family: 'Amiri', serif;
            font-size: 4.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 32px;
            line-height: 1.1;
            letter-spacing: -0.02em;
            background: linear-gradient(135deg, var(--primary-emerald) 0%, var(--royal-gold) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 4px 16px rgba(212, 175, 55, 0.2);
            animation: floating 3s ease-in-out infinite;
        }

        .hero .subtitle {
            font-size: 1.375rem;
            color: var(--text-secondary);
            margin-bottom: 48px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 500;
            line-height: 1.7;
        }

        .call-to-action-box {
            background: var(--pure-white);
            border: 3px solid;
            border-image: var(--gradient-emerald-gold) 1;
            padding: 48px 40px;
            border-radius: 24px;
            margin: 80px auto;
            max-width: 900px;
            box-shadow: var(--shadow-exclusive);
            position: relative;
            overflow: hidden;
        }

        .call-to-action-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-emerald-gold);
        }

        .call-to-action-box .urgent-icon {
            font-size: 3rem;
            color: #DC2626;
            margin-bottom: 24px;
            animation: urgent-pulse 2s ease-in-out infinite;
        }

        @keyframes urgent-pulse {
            0%, 100% { transform: scale(1); filter: drop-shadow(0 0 10px rgba(220, 38, 38, 0.4)); }
            50% { transform: scale(1.1); filter: drop-shadow(0 0 20px rgba(220, 38, 38, 0.8)); }
        }

        .call-to-action-box h3 {
            font-size: 2rem;
            margin-bottom: 20px;
            font-weight: 800;
            color: var(--primary-emerald);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .call-to-action-box p {
            font-size: 1.25rem;
            line-height: 1.7;
            color: var(--text-secondary);
            margin-bottom: 16px;
        }

        .premium-price-section {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 32px;
            margin: 64px 0;
            flex-wrap: wrap;
        }

        .original-price {
            font-size: 1.75rem;
            text-decoration: line-through;
            color: var(--text-muted);
            font-weight: 500;
        }

        .current-price {
            font-size: 4.5rem;
            font-weight: 900;
            background: var(--gradient-emerald-gold);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-family: 'Plus Jakarta Sans', sans-serif;
            text-shadow: 0 4px 16px rgba(212, 175, 55, 0.3);
        }

        .exclusive-discount {
            background: linear-gradient(45deg, #DC2626, #EF4444);
            color: white;
            padding: 12px 20px;
            border-radius: 30px;
            font-weight: 800;
            font-size: 16px;
            animation: discount-pulse 2s infinite;
            box-shadow: var(--shadow-luxury);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        @keyframes discount-pulse {
            0%, 100% { transform: scale(1); box-shadow: var(--shadow-luxury); }
            50% { transform: scale(1.05); box-shadow: var(--shadow-royal); }
        }

        .hero-cta {
            margin-top: 64px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 18px 32px;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: 'Plus Jakarta Sans', sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-hero-premium {
            font-size: 1.5rem;
            padding: 24px 64px;
            border-radius: 50px;
            font-weight: 800;
            background: var(--gradient-emerald-gold);
            color: var(--pure-white);
            box-shadow: var(--shadow-premium);
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            border: 2px solid transparent;
        }

        .btn-hero-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.8s ease;
        }

        .btn-hero-premium:hover::before {
            left: 100%;
        }

        .btn-hero-premium:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow: var(--shadow-exclusive);
            border-color: var(--royal-gold);
        }

        .btn-hero-premium i {
            margin-right: 12px;
            font-size: 1.25rem;
        }

        /* Warning Section */
        .warning {
            padding: 120px 0;
            background: linear-gradient(135deg, #FEE2E2, #FECACA);
            position: relative;
        }

        .warning::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 10% 20%, rgba(220, 38, 38, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 90% 80%, rgba(239, 68, 68, 0.05) 0%, transparent 50%);
        }

        .section-title {
            text-align: center;
            font-family: 'Amiri', serif;
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 24px;
            color: var(--text-primary);
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--gradient-emerald-gold);
            border-radius: 2px;
        }

        .section-subtitle {
            text-align: center;
            font-size: 1.25rem;
            color: var(--text-secondary);
            margin-bottom: 80px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 500;
        }

        .warning-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
            margin-top: 80px;
            position: relative;
        }

        .warning-card {
            background: var(--pure-white);
            padding: 48px 32px;
            border-radius: 24px;
            text-align: center;
            box-shadow: var(--shadow-luxury);
            border: 3px solid #DC2626;
            position: relative;
            overflow: hidden;
        }

        .warning-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(135deg, #DC2626, #EF4444);
        }

        .warning-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #DC2626, #EF4444);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 2rem;
            color: var(--pure-white);
            box-shadow: var(--shadow-premium);
            animation: warning-pulse 2s ease-in-out infinite;
        }

        @keyframes warning-pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .warning-card h3 {
            font-size: 1.5rem;
            font-weight: 800;
            color: #DC2626;
            margin-bottom: 16px;
            text-transform: uppercase;
        }

        .warning-card p {
            color: var(--text-secondary);
            font-size: 1rem;
            line-height: 1.7;
            font-weight: 500;
        }

        /* Features Section - Ultra Premium */
        .features {
            padding: 120px 0;
            background: var(--pure-white);
            position: relative;
        }

        .features::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 10% 20%, rgba(27, 94, 63, 0.02) 0%, transparent 50%),
                radial-gradient(circle at 90% 80%, rgba(212, 175, 55, 0.02) 0%, transparent 50%);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 40px;
            margin-top: 80px;
            position: relative;
        }

        .luxury-feature-card {
            background: var(--pure-white);
            padding: 56px 40px;
            border-radius: 32px;
            text-align: center;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-luxury);
        }

        .luxury-feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: var(--gradient-emerald-gold);
        }

        .luxury-feature-card::after {
            content: '';
            position: absolute;
            top: -100%;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(212, 175, 55, 0.03), rgba(27, 94, 63, 0.03));
            transition: top 0.5s ease;
        }

        .luxury-feature-card:hover::after {
            top: 0;
        }

        .luxury-feature-card:hover {
            transform: translateY(-16px) scale(1.02);
            box-shadow: var(--shadow-exclusive);
            border-color: var(--royal-gold);
        }

        .luxury-icon {
            width: 100px;
            height: 100px;
            background: var(--gradient-emerald-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 32px;
            font-size: 2.5rem;
            color: var(--pure-white);
            box-shadow: var(--shadow-premium);
            position: relative;
            z-index: 2;
        }

        .luxury-feature-card h3 {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 20px;
            position: relative;
            z-index: 2;
        }

        .luxury-feature-card p {
            color: var(--text-secondary);
            font-size: 1.125rem;
            line-height: 1.8;
            position: relative;
            z-index: 2;
        }

        /* CTA Section - Ultra Exclusive */
        .cta {
            padding: 120px 0;
            background: var(--gradient-emerald-gold);
            color: var(--pure-white);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 50%);
            animation: rotate-reverse 25s linear infinite;
        }

        @keyframes rotate-reverse {
            from { transform: rotate(360deg); }
            to { transform: rotate(0deg); }
        }

        .cta-content {
            position: relative;
            z-index: 2;
        }

        .cta h2 {
            font-family: 'Amiri', serif;
            font-size: 3.75rem;
            margin-bottom: 32px;
            font-weight: 700;
            text-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
        }

        .urgency-text {
            font-size: 1.375rem;
            margin-bottom: 56px;
            opacity: 0.95;
            line-height: 1.7;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 500;
        }

        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 32px;
            flex-wrap: wrap;
        }

        .btn-cta-main {
            background: var(--pure-white);
            color: var(--primary-emerald);
            font-size: 1.375rem;
            padding: 24px 56px;
            font-weight: 800;
            border-radius: 50px;
            box-shadow: var(--shadow-exclusive);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-cta-main:hover {
            background: var(--cream-luxury);
            transform: translateY(-4px) scale(1.05);
        }

        .btn-cta-secondary {
            background: transparent;
            color: var(--pure-white);
            border: 3px solid var(--pure-white);
            font-size: 1.25rem;
            padding: 21px 48px;
            font-weight: 700;
            border-radius: 50px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-cta-secondary:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-4px);
        }

        .cta-note {
            margin-top: 40px;
            font-size: 1rem;
            opacity: 0.9;
            font-weight: 600;
        }

        .cta-note i {
            margin-right: 8px;
            color: var(--bright-gold);
        }

        /* Footer - Premium */
        footer {
            background: var(--charcoal);
            color: var(--pure-white);
            text-align: center;
            padding: 60px 0;
            position: relative;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--gradient-emerald-gold);
        }

        footer p {
            opacity: 0.8;
            font-size: 16px;
            font-weight: 500;
        }

        /* Access Modal - Ultra Luxury */
        .modal {
            display: none;
            position: fixed;
            z-index: 3000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(12px);
        }

        .modal-content {
            background: var(--pure-white);
            margin: 8% auto;
            padding: 56px 48px;
            border-radius: 32px;
            width: 90%;
            max-width: 520px;
            text-align: center;
            box-shadow: var(--shadow-exclusive);
            position: relative;
            border: 2px solid;
            border-image: var(--gradient-emerald-gold) 1;
        }

        .modal-header {
            margin-bottom: 40px;
        }

        .modal-luxury-icon {
            width: 100px;
            height: 100px;
            background: var(--gradient-emerald-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 32px;
            color: var(--pure-white);
            font-size: 2.5rem;
            box-shadow: var(--shadow-premium);
            animation: modal-glow 2s ease-in-out infinite;
        }

        @keyframes modal-glow {
            0%, 100% { box-shadow: var(--shadow-premium); }
            50% { box-shadow: var(--shadow-royal); }
        }

        .modal h2 {
            font-family: 'Amiri', serif;
            font-size: 2.25rem;
            color: var(--text-primary);
            margin-bottom: 12px;
            font-weight: 700;
        }

        .modal p {
            color: var(--text-secondary);
            font-size: 1.125rem;
            font-weight: 500;
        }

        .luxury-token-input {
            width: 100%;
            padding: 20px 24px;
            border: 3px solid var(--platinum);
            border-radius: 16px;
            font-size: 1.125rem;
            margin-bottom: 32px;
            transition: all 0.3s ease;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            text-align: center;
            letter-spacing: 1px;
        }

        .luxury-token-input:focus {
            outline: none;
            border-color: var(--royal-gold);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.2);
        }

        .modal-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
        }

        .btn-modal-premium {
            background: var(--gradient-emerald-gold);
            color: var(--pure-white);
            padding: 18px 40px;
            font-weight: 700;
            border-radius: 50px;
            font-size: 1.125rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-modal-premium:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-luxury);
        }

        .btn-modal-secondary {
            background: transparent;
            color: var(--text-secondary);
            padding: 18px 32px;
            border: 2px solid var(--platinum);
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-modal-secondary:hover {
            border-color: var(--text-secondary);
            background: var(--text-secondary);
            color: var(--pure-white);
        }

        .close {
            position: absolute;
            right: 24px;
            top: 24px;
            color: var(--text-muted);
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close:hover {
            color: var(--text-primary);
            background: var(--platinum);
        }

        .luxury-error-message {
            background: linear-gradient(135deg, #FEE2E2, #FECACA);
            border: 2px solid #EF4444;
            color: #DC2626;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 16px;
            font-weight: 600;
            display: none;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 3.25rem;
            }
            
            .hero .subtitle {
                font-size: 1.125rem;
            }
            
            .premium-price-section {
                flex-direction: column;
                gap: 20px;
            }
            
            .current-price {
                font-size: 3.25rem;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .features-grid, .warning-grid {
                grid-template-columns: 1fr;
                gap: 32px;
            }
            
            .modal-content {
                margin: 15% auto;
                padding: 40px 32px;
            }
            
            .section-title {
                font-size: 2.75rem;
            }
            
            .cta h2 {
                font-size: 2.75rem;
            }
            
            .nav-buttons {
                flex-direction: column;
                gap: 12px;
            }
            
            .logo {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            .hero {
                padding: 140px 0 100px;
            }
            
            .hero h1 {
                font-size: 2.75rem;
            }
            
            .btn-hero-premium {
                font-size: 1.25rem;
                padding: 20px 48px;
            }
            
            .call-to-action-box {
                padding: 36px 24px;
                margin: 60px auto;
            }
            
            .luxury-feature-card, .warning-card {
                padding: 40px 24px;
            }
        }

        /* Premium Animations */
        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
        }

        .fade-in-up {
            opacity: 0;
            transform: translateY(40px);
            animation: fadeInUp 1s ease forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .scale-in {
            transform: scale(0.9);
            opacity: 0;
            animation: scaleIn 0.8s ease forwards;
        }

        @keyframes scaleIn {
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Luxury Loading States */
        .btn-loading {
            position: relative;
            pointer-events: none;
        }

        .btn-loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            margin: auto;
            border: 2px solid transparent;
            border-top-color: currentColor;
            border-radius: 50%;
            animation: button-loading-spinner 1s ease infinite;
        }

        @keyframes button-loading-spinner {
            from { transform: rotate(0turn); }
            to { transform: rotate(1turn); }
        }
    </style>
</head>
<body>
    <header>
        <nav class="container">
            <a href="#" class="logo">MoslemTech</a>
            <div class="nav-buttons">
                <button onclick="openAccessModal()" class="btn-chat-ai">
                    <i class="fas fa-robot"></i> Chat AI Eksklusif
                </button>
            </div>
        </nav>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="hero">
            <div class="container">
                <div class="hero-content fade-in-up">
                    <div class="exclusive-badge">
                        <i class="fas fa-fire"></i>
                        WAHAI SAUDARAKU, INILAH SAATNYA KITA BANGKIT!
                    </div>
                    
                    <h1 class="floating">23 Teknik AI untuk Muslim</h1>
                    <p class="subtitle">
                        Menguasai ChatGPT sebagai Senjata Dakwah, Jalan Rezeki, dan Strategi Bertahan di Akhir Zaman Digital
                    </p>
                    
                    <div class="call-to-action-box scale-in">
                        <div class="urgent-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h3>BUKAN ESOK. BUKAN LUSA. TAPI SEKARANG.</h3>
                        <p>Kecerdasan Buatan (AI) bukanlah sekadar mainan. Ia telah merambah dan mengambil alih pekerjaan, tugas, bahkan ruang dakwah kita.</p>
                        <p>Jika kita masih berdiam diri dalam kelalaian, jika kita masih asyik dengan guliran tanpa ilmu, jika kita masih menunggu orang lain untuk bertindak lebih dulu, maka kita akan terus tertinggal di belakang.</p>
                        <p><strong>Ini bukan sekadar buku, melainkan 126 halaman berisi ilmu praktis dan rahasia teknikal untuk membekali diri.</strong></p>
                    </div>
                    
                    <div class="premium-price-section">
                        <span class="original-price">Rp 234.000</span>
                        <span class="current-price">Rp 73.999</span>
                        <span class="exclusive-discount">
                            <i class="fas fa-fire"></i> Harga Istimewa
                        </span>
                    </div>
                    
                    <div class="hero-cta">
                        <a href="https://lynk.id/marszye/qplyjy4gxgxd/checkout" class="btn btn-hero-premium">
                            <i class="fas fa-book-open"></i> DAPATKAN MAHAKARYA INI
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Warning Section -->
        <section class="warning">
            <div class="container">
                <h2 class="section-title">INGATLAH!</h2>
                <p class="section-subtitle">
                    Jika kita terlambat dalam memahami dan menguasai teknologi ini...
                </p>
                
                <div class="warning-grid">
                    <div class="warning-card fade-in-up">
                        <div class="warning-icon">
                            <i class="fas fa-hourglass-end"></i>
                        </div>
                        <h3>Kehilangan Peluang</h3>
                        <p>Kita bukan hanya kehilangan peluang yang ada, melainkan bisa jadi kita adalah generasi terakhir yang berjuang sebelum umat ini terpuruk jauh di belakang.</p>
                    </div>
                    
                    <div class="warning-card fade-in-up">
                        <div class="warning-icon">
                            <i class="fas fa-baby"></i>
                        </div>
                        <h3>Anak Cucu Menanggung</h3>
                        <p>Bayangkanlah! Anak cucu kita akan menanggung akibatnya. Mereka akan hidup di dunia yang dikuasai oleh teknologi dan informasi yang tidak berada di tangan umat Islam.</p>
                    </div>
                    
                    <div class="warning-card fade-in-up">
                        <div class="warning-icon">
                            <i class="fas fa-crown"></i>
                        </div>
                        <h3>Seharusnya Kita Pelopor</h3>
                        <p>Padahal seharusnya kitalah yang menjadi pelopornya. Umat Islam tidak boleh menjadi sekadar konsumer teknologi. Kita wajib menguasai, menggunakan, dan menyebarkan ilmu ini.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features">
            <div class="container">
                <h2 class="section-title">Ini Tentang Gerakan</h2>
                <p class="section-subtitle">
                    Satu Muslim yang tercerahkan oleh AI adalah satu titik cahaya yang akan menerangi kegelapan
                </p>
                
                <div class="features-grid">
                    <div class="luxury-feature-card fade-in-up">
                        <div class="luxury-icon">
                            <i class="fas fa-book-quran"></i>
                        </div>
                        <h3>126 Halaman Ilmu Praktis</h3>
                        <p>Berisi rahasia teknikal untuk membekali diri dalam menghadapi era digital. Tidak sekadar teori, tapi panduan praktis yang langsung bisa diterapkan.</p>
                    </div>
                    
                    <div class="luxury-feature-card fade-in-up">
                        <div class="luxury-icon">
                            <i class="fas fa-robot"></i>
                        </div>
                        <h3>AI Konsultan Muslim</h3>
                        <p>Dapatkan akses ke AI Konsultan Muslim. teknologi yang disesuaikan dengan nilai-nilai Islam.</p>
                    </div>
                    
                    <div class="luxury-feature-card fade-in-up">
                        <div class="luxury-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Bagian dari Perjuangan</h3>
                        <p>Engkau bukanlah sekadar pembeli. Engkau adalah bagian dari perjuangan suci ini. Semakin banyak di antara kita yang bangkit, semakin dekat kita dengan era keemasan ilmu pengetahuan.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta">
            <div class="container">
                <div class="cta-content">
                    <h2>Jangan Menjadi Penonton Pasif!</h2>
                    <p class="urgency-text">
                        Sebarkanlah risalah ini. Kirimkan kepada keluarga, sahabat, grup, dan seluruh kerabatmu. Jangan biarkan dakwah berbasis teknologi ini terhenti pada dirimu.<br>
                        <strong>Ilmu ini terlalu berharga jika hanya engkau yang memilikinya. Dan sungguh berbahaya jika Muslim lain tidak menyadarinya.</strong>
                    </p>
                    
                    <div class="cta-buttons">
                        <a href="https://lynk.id/marszye/qplyjy4gxgxd/checkout" class="btn btn-cta-main">
                            <i class="fas fa-fist-raised"></i> JADILAH PELAKU
                        </a>
                        <button onclick="openAccessModal()" class="btn btn-cta-secondary">
                            <i class="fas fa-robot"></i> Akses AI Muslim
                        </button>
                    </div>
                    
                    <p class="cta-note">
                        <i class="fas fa-lightbulb"></i> 
                        Jadilah penyebar cahaya kebaikan di era digital ini
                    </p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 MoslemTech. Menyebarkan Risalah Ilmu untuk Umat | Gerakan Muslim Menguasai Teknologi</p>
        </div>
    </footer>

    <!-- Premium Access Modal -->
    <div id="accessModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div class="modal-header">
                <div class="modal-luxury-icon">
                    <i class="fas fa-key"></i>
                </div>
                <h2>Akses AI Konsultan Muslim</h2>
                <p>Masukkan kode akses untuk menggunakan AI yang telah disesuaikan dengan nilai-nilai Islam</p>
            </div>
            
            <div id="errorMessage" class="luxury-error-message">
                <i class="fas fa-exclamation-triangle"></i> Kode akses tidak valid. Silakan hubungi admin untuk mendapatkan akses.
            </div>
            
            <form id="accessForm">
                <input 
                    type="password" 
                    id="tokenInput" 
                    class="luxury-token-input" 
                    placeholder="MASUKKAN KODE AKSES..." 
                    required
                >
                <div class="modal-buttons">
                    <button type="submit" class="btn btn-modal-premium">
                        <i class="fas fa-unlock"></i> Akses Sekarang
                    </button>
                    <button type="button" onclick="closeAccessModal()" class="btn btn-modal-secondary">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Valid premium access tokens
        const validTokens = ['muslim2025', 'dakwahdigital', 'aimuslim'];
        
        // Premium modal functions
        function openAccessModal() {
            document.getElementById('accessModal').style.display = 'block';
            document.getElementById('tokenInput').focus();
            document.body.style.overflow = 'hidden';
        }
        
        function closeAccessModal() {
            document.getElementById('accessModal').style.display = 'none';
            document.getElementById('tokenInput').value = '';
            document.getElementById('errorMessage').style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('accessModal');
            if (event.target == modal) {
                closeAccessModal();
            }
        }
        
        // Close modal with X button
        document.querySelector('.close').onclick = closeAccessModal;
        
        // Premium form submission
        document.getElementById('accessForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const token = document.getElementById('tokenInput').value.trim();
            const errorMessage = document.getElementById('errorMessage');
            const submitBtn = this.querySelector('button[type="submit"]');
            
            // Add loading state
            submitBtn.classList.add('btn-loading');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memverifikasi...';
            
            setTimeout(() => {
                if (validTokens.includes(token)) {
                    // Success
                    submitBtn.innerHTML = '<i class="fas fa-check"></i> Akses Diterima!';
                    submitBtn.style.background = 'linear-gradient(135deg, #10B981, #059669)';
                    
                    setTimeout(() => {
                        window.location.href = `aichat.php?token=${token}`;
                    }, 1000);
                } else {
                    // Error handling
                    errorMessage.style.display = 'block';
                    submitBtn.classList.remove('btn-loading');
                    submitBtn.innerHTML = '<i class="fas fa-unlock"></i> Akses Sekarang';
                    document.getElementById('tokenInput').focus();
                }
            }, 1500);
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAccessModal();
            }
        });
        
        // Premium animations and interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Intersection Observer for animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -100px 0px'
            };
            
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('fade-in-up');
                    }
                });
            }, observerOptions);
            
            // Observe elements for animation
            document.querySelectorAll('.luxury-feature-card, .warning-card').forEach(card => {
                observer.observe(card);
            });
            
            // Premium header scroll effect
            window.addEventListener('scroll', function() {
                const header = document.querySelector('header');
                const scrolled = window.pageYOffset;
                
                if (scrolled > 100) {
                    header.style.background = 'rgba(255, 255, 255, 0.98)';
                    header.style.boxShadow = 'var(--shadow-premium)';
                } else {
                    header.style.background = 'var(--glass-bg)';
                    header.style.boxShadow = 'var(--shadow-luxury)';
                }
            });
            
            // Islamic greeting
            function showIslamicGreeting() {
                const greeting = document.createElement('div');
                greeting.style.cssText = `
                    position: fixed;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    background: var(--gradient-emerald-gold);
                    color: var(--pure-white);
                    padding: 24px 48px;
                    border-radius: 20px;
                    font-size: 1.75rem;
                    font-weight: 700;
                    z-index: 4000;
                    box-shadow: var(--shadow-exclusive);
                    animation: greetingFade 4s ease-in-out forwards;
                    font-family: 'Amiri', serif;
                    text-align: center;
                    border: 2px solid var(--royal-gold);
                `;
                greeting.innerHTML = 'Assalamu\'alaikum Warahmatullahi Wabarakatuh<br><small style="font-size: 1rem; opacity: 0.9; font-family: \'Plus Jakarta Sans\', sans-serif;">Mari Bangkit Bersama</small>';
                
                const style = document.createElement('style');
                style.textContent = `
                    @keyframes greetingFade {
                        0% { opacity: 0; transform: translate(-50%, -50%) scale(0.8); }
                        15%, 85% { opacity: 1; transform: translate(-50%, -50%) scale(1); }
                        100% { opacity: 0; transform: translate(-50%, -50%) scale(0.8); }
                    }
                `;
                document.head.appendChild(style);
                document.body.appendChild(greeting);
                
                setTimeout(() => {
                    greeting.remove();
                    style.remove();
                }, 4000);
            }
            
            // Show greeting
            setTimeout(showIslamicGreeting, 800);
        });
    </script>
</body>
</html>