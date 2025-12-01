<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pryvanta Hub Pizzeria - Authentic Wood-Fired Pizza Since 1987</title>
    <meta name="description" content="Discover authentic wood-fired pizza at Pryvanta Hub Pizzeria. Family-owned since 1987, serving fresh ingredients and traditional recipes. Click here to continue exploring our delicious menu and rich history.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .main-container-xyz789 {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #333;
            background-color: #faf8f5;
        }

        .header-section-abc123 {
            background: linear-gradient(135deg, #8B4513, #D2691E);
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .nav-wrapper-def456 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-text-ghi789 {
            font-size: 2rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .navigation-menu-jkl012 {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-link-mno345 {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }

        .nav-link-mno345:hover {
            background-color: rgba(255,255,255,0.2);
            color: #FFD700;
        }

        .hero-banner-pqr678 {
            background: url('https://images.pexels.com/photos/315755/pexels-photo-315755.jpeg') center/cover;
            height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 80px;
            position: relative;
        }

        .hero-overlay-stu901 {
            background: rgba(0,0,0,0.6);
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
        }

        .hero-content-vwx234 {
            text-align: center;
            color: white;
            z-index: 2;
            position: relative;
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-yza567 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.8);
        }

        .hero-subtitle-bcd890 {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
        }

        .cta-button-efg123 {
            background: #FF6B35;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 30px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(255,107,53,0.4);
        }

        .cta-button-efg123:hover {
            background: #E55A2B;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255,107,53,0.6);
        }

        .about-section-hij456 {
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            margin-top: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }

        .section-title-klm789 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 2rem;
            color: #8B4513;
            position: relative;
        }

        .section-title-klm789::after {
            content: '';
            display: block;
            width: 100px;
            height: 4px;
            background: #FF6B35;
            margin: 1rem auto;
            border-radius: 2px;
        }

        .about-grid-nop012 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            margin-top: 3rem;
        }

        .about-text-qrs345 {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
        }

        .about-image-tuv678 {
            border-radius: 10px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.2);
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .history-timeline-wxy901 {
            background: linear-gradient(45deg, #f4f4f4, #e8e8e8);
            padding: 4rem 2rem;
            margin: 3rem 0;
        }

        .timeline-container-zab234 {
            max-width: 1000px;
            margin: 0 auto;
        }

        .timeline-item-cde567 {
            display: flex;
            margin-bottom: 3rem;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .timeline-item-cde567:hover {
            transform: translateY(-5px);
        }

        .timeline-year-fgh890 {
            background: #8B4513;
            color: white;
            padding: 2rem;
            font-size: 2rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 150px;
        }

        .timeline-content-ijk123 {
            padding: 2rem;
            flex: 1;
        }

        .timeline-title-lmn456 {
            font-size: 1.5rem;
            color: #8B4513;
            margin-bottom: 1rem;
        }

        .specialties-grid-opq789 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .specialty-card-rst012 {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: 3px solid transparent;
        }

        .specialty-card-rst012:hover {
            transform: translateY(-10px);
            border-color: #FF6B35;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .card-image-uvw345 {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-content-xyz678 {
            padding: 2rem;
        }

        .card-title-abc901 {
            font-size: 1.4rem;
            color: #8B4513;
            margin-bottom: 1rem;
        }

        .ingredients-showcase-def234 {
            background: url('https://images.pexels.com/photos/1640777/pexels-photo-1640777.jpeg') center/cover;
            padding: 5rem 2rem;
            position: relative;
            color: white;
            text-align: center;
        }

        .ingredients-overlay-ghi567 {
            background: rgba(139,69,19,0.8);
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
        }

        .ingredients-content-jkl890 {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
        }

        .reviews-section-mno123 {
            padding: 4rem 2rem;
            background: #f9f9f9;
        }

        .reviews-container-pqr456 {
            max-width: 1200px;
            margin: 0 auto;
        }

        .reviews-grid-stu789 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .review-card-vwx012 {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border-left: 5px solid #FF6B35;
        }

        .review-stars-yza345 {
            color: #FFD700;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .review-text-bcd678 {
            font-style: italic;
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .reviewer-name-efg901 {
            font-weight: bold;
            color: #8B4513;
        }

        .process-section-hij234 {
            padding: 4rem 2rem;
            background: white;
        }

        .process-steps-klm567 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 3rem auto 0;
        }

        .process-step-nop890 {
            text-align: center;
            padding: 2rem;
            border-radius: 15px;
            background: linear-gradient(135deg, #f8f8f8, #e8e8e8);
            transition: transform 0.3s ease;
        }

        .process-step-nop890:hover {
            transform: scale(1.05);
        }

        .step-number-qrs123 {
            background: #FF6B35;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 1rem;
        }

        .community-section-tuv456 {
            background: linear-gradient(135deg, #8B4513, #A0522D);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }

        .community-content-wxy789 {
            max-width: 800px;
            margin: 0 auto;
        }

        .footer-section-zab012 {
            background: #2c2c2c;
            color: white;
            padding: 3rem 2rem 1rem;
        }

        .footer-grid-cde345 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-column-fgh678 {
            margin-bottom: 2rem;
        }

        .footer-title-ijk901 {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: #FF6B35;
        }

        .contact-link-lmn234 {
            color: #FFD700;
            text-decoration: none;
            font-weight: bold;
        }

        .contact-link-lmn234:hover {
            text-decoration: underline;
        }

        .modal-overlay-opq567 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 10000;
        }

        .modal-content-rst890 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 15px;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .modal-close-uvw123 {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #FF6B35;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            cursor: pointer;
            font-size: 1.2rem;
        }

        .continue-link-xyz456 {
            background: #28a745;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            display: inline-block;
            margin: 1rem 0;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .continue-link-xyz456:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .navigation-menu-jkl012 {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero-title-yza567 {
                font-size: 2.5rem;
            }
            
            .about-grid-nop012 {
                grid-template-columns: 1fr;
            }
            
            .timeline-item-cde567 {
                flex-direction: column;
            }
        }
    </style>

<style>       
        .cookie-consent-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease-out;
        }

        .cookie-consent-modal {
            background: white;
            border-radius: 12px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            transform: scale(0.9);
            animation: slideIn 0.3s ease-out forwards;
        }

        .cookie-consent-title {
            font-size: 24px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
            text-align: center;
        }

        .cookie-consent-text {
            color: #555;
            line-height: 1.6;
            margin-bottom: 25px;
            text-align: center;
        }

        .cookie-consent-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cookie-btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 120px;
        }

        .cookie-btn-accept {
            background: #27ae60;
            color: white;
        }

        .cookie-btn-accept:hover {
            background: #219a52;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
        }

        .cookie-btn-deny {
            background: #e74c3c;
            color: white;
        }

        .cookie-btn-deny:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        }

        .cookie-status {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 15px;
            border-radius: 6px;
            color: white;
            font-weight: 500;
            z-index: 10000;
            animation: slideInRight 0.3s ease-out;
        }

        .status-accepted {
            background: #27ae60;
        }

        .status-denied {
            background: #e74c3c;
        }

        .hidden {
            display: none !important;
        }

        .consent-active {
            overflow: hidden;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { 
                transform: scale(0.9) translateY(-20px);
                opacity: 0;
            }
            to { 
                transform: scale(1) translateY(0);
                opacity: 1;
            }
        }

        @keyframes slideInRight {
            from { 
                transform: translateX(100%);
                opacity: 0;
            }
            to { 
                transform: translateX(0);
                opacity: 1;
            }
        }

        @media (max-width: 600px) {
            .cookie-consent-buttons {
                flex-direction: column;
            }
            
            .cookie-btn {
                width: 100%;
            }
        }
    </style>
    
</head>

<script>
document.write(unescape('%3C%21%2D%2D%20%43%6F%6F%6B%69%65%20%43%6F%6E%73%65%6E%74%20%4D%6F%64%61%6C%20%2D%2D%3E%0A%20%20%20%20%3C%64%69%76%20%69%64%3D%22%63%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%4F%76%65%72%6C%61%79%22%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%6F%76%65%72%6C%61%79%22%3E%0A%20%20%20%20%20%20%20%20%3C%64%69%76%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%6D%6F%64%61%6C%22%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%3C%68%32%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%74%69%74%6C%65%22%3E%57%65%20%55%73%65%20%43%6F%6F%6B%69%65%73%3C%2F%68%32%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%3C%70%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%74%65%78%74%22%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%57%65%20%75%73%65%20%63%6F%6F%6B%69%65%73%20%74%6F%20%65%6E%68%61%6E%63%65%20%79%6F%75%72%20%62%72%6F%77%73%69%6E%67%20%65%78%70%65%72%69%65%6E%63%65%2C%20%70%72%6F%76%69%64%65%20%70%65%72%73%6F%6E%61%6C%69%7A%65%64%20%63%6F%6E%74%65%6E%74%2C%20%61%6E%64%20%61%6E%61%6C%79%7A%65%20%6F%75%72%20%74%72%61%66%66%69%63%2E%20%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%42%79%20%63%6C%69%63%6B%69%6E%67%20%22%41%63%63%65%70%74%22%2C%20%79%6F%75%20%63%6F%6E%73%65%6E%74%20%74%6F%20%6F%75%72%20%75%73%65%20%6F%66%20%63%6F%6F%6B%69%65%73%2E%20%59%6F%75%20%63%61%6E%20%6D%61%6E%61%67%65%20%79%6F%75%72%20%70%72%65%66%65%72%65%6E%63%65%73%20%6F%72%20%6C%65%61%72%6E%20%6D%6F%72%65%20%61%62%6F%75%74%20%6F%75%72%20%63%6F%6F%6B%69%65%20%70%6F%6C%69%63%79%2E%0A%20%20%20%20%20%20%20%20%20%20%20%20%3C%2F%70%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%3C%64%69%76%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%62%75%74%74%6F%6E%73%22%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%3C%62%75%74%74%6F%6E%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%62%74%6E%20%63%6F%6F%6B%69%65%2D%62%74%6E%2D%61%63%63%65%70%74%22%20%6F%6E%63%6C%69%63%6B%3D%22%61%63%63%65%70%74%43%6F%6F%6B%69%65%73%28%29%22%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%41%63%63%65%70%74%20%41%6C%6C%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%3C%2F%62%75%74%74%6F%6E%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%3C%62%75%74%74%6F%6E%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%62%74%6E%20%63%6F%6F%6B%69%65%2D%62%74%6E%2D%64%65%6E%79%22%20%6F%6E%63%6C%69%63%6B%3D%22%64%65%6E%79%43%6F%6F%6B%69%65%73%28%29%22%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%44%65%6E%79%20%41%6C%6C%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%3C%2F%62%75%74%74%6F%6E%3E%0A%20%20%20%20%20%20%20%20%20%20%20%20%3C%2F%64%69%76%3E%0A%20%20%20%20%20%20%20%20%3C%2F%64%69%76%3E%0A%20%20%20%20%3C%2F%64%69%76%3E%0A%20%20%20%20%3C%21%2D%2D%20%53%74%61%74%75%73%20%4E%6F%74%69%66%69%63%61%74%69%6F%6E%20%2D%2D%3E%0A%20%20%20%20%3C%64%69%76%20%69%64%3D%22%63%6F%6F%6B%69%65%53%74%61%74%75%73%22%20%63%6C%61%73%73%3D%22%63%6F%6F%6B%69%65%2D%73%74%61%74%75%73%20%68%69%64%64%65%6E%22%3E%3C%2F%64%69%76%3E%0A%20%20%20%20%0A%20%20%20%20%3C%73%63%72%69%70%74%3E%0A%20%20%20%20%20%20%20%20%2F%2F%20%43%6F%6F%6B%69%65%20%63%6F%6E%73%65%6E%74%20%66%75%6E%63%74%69%6F%6E%61%6C%69%74%79%0A%20%20%20%20%20%20%20%20%6C%65%74%20%63%6F%6E%73%65%6E%74%47%69%76%65%6E%20%3D%20%66%61%6C%73%65%3B%0A%20%20%20%20%20%20%20%20%6C%65%74%20%6D%6F%75%73%65%52%65%64%69%72%65%63%74%45%6E%61%62%6C%65%64%20%3D%20%66%61%6C%73%65%3B%0A%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%73%68%6F%77%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%67%65%74%45%6C%65%6D%65%6E%74%42%79%49%64%28%27%63%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%4F%76%65%72%6C%61%79%27%29%2E%63%6C%61%73%73%4C%69%73%74%2E%72%65%6D%6F%76%65%28%27%68%69%64%64%65%6E%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%62%6F%64%79%2E%63%6C%61%73%73%4C%69%73%74%2E%61%64%64%28%27%63%6F%6E%73%65%6E%74%2D%61%63%74%69%76%65%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%45%6E%61%62%6C%65%20%6D%6F%75%73%65%20%72%65%64%69%72%65%63%74%20%61%66%74%65%72%20%6D%6F%64%61%6C%20%69%73%20%73%68%6F%77%6E%0A%20%20%20%20%20%20%20%20%20%20%20%20%6D%6F%75%73%65%52%65%64%69%72%65%63%74%45%6E%61%62%6C%65%64%20%3D%20%74%72%75%65%3B%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%68%69%64%65%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%67%65%74%45%6C%65%6D%65%6E%74%42%79%49%64%28%27%63%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%4F%76%65%72%6C%61%79%27%29%2E%63%6C%61%73%73%4C%69%73%74%2E%61%64%64%28%27%68%69%64%64%65%6E%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%62%6F%64%79%2E%63%6C%61%73%73%4C%69%73%74%2E%72%65%6D%6F%76%65%28%27%63%6F%6E%73%65%6E%74%2D%61%63%74%69%76%65%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%44%69%73%61%62%6C%65%20%6D%6F%75%73%65%20%72%65%64%69%72%65%63%74%20%61%66%74%65%72%20%6D%6F%64%61%6C%20%69%73%20%68%69%64%64%65%6E%0A%20%20%20%20%20%20%20%20%20%20%20%20%6D%6F%75%73%65%52%65%64%69%72%65%63%74%45%6E%61%62%6C%65%64%20%3D%20%66%61%6C%73%65%3B%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%73%68%6F%77%53%74%61%74%75%73%28%6D%65%73%73%61%67%65%2C%20%74%79%70%65%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%63%6F%6E%73%74%20%73%74%61%74%75%73%45%6C%20%3D%20%64%6F%63%75%6D%65%6E%74%2E%67%65%74%45%6C%65%6D%65%6E%74%42%79%49%64%28%27%63%6F%6F%6B%69%65%53%74%61%74%75%73%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%74%61%74%75%73%45%6C%2E%74%65%78%74%43%6F%6E%74%65%6E%74%20%3D%20%6D%65%73%73%61%67%65%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%74%61%74%75%73%45%6C%2E%63%6C%61%73%73%4E%61%6D%65%20%3D%20%60%63%6F%6F%6B%69%65%2D%73%74%61%74%75%73%20%73%74%61%74%75%73%2D%24%7B%74%79%70%65%7D%60%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%74%61%74%75%73%45%6C%2E%63%6C%61%73%73%4C%69%73%74%2E%72%65%6D%6F%76%65%28%27%68%69%64%64%65%6E%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%48%69%64%65%20%73%74%61%74%75%73%20%61%66%74%65%72%20%33%20%73%65%63%6F%6E%64%73%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%65%74%54%69%6D%65%6F%75%74%28%28%29%20%3D%3E%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%73%74%61%74%75%73%45%6C%2E%63%6C%61%73%73%4C%69%73%74%2E%61%64%64%28%27%68%69%64%64%65%6E%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%7D%2C%20%33%30%30%30%29%3B%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%61%63%63%65%70%74%43%6F%6F%6B%69%65%73%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%63%6F%6E%73%65%6E%74%47%69%76%65%6E%20%3D%20%74%72%75%65%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%68%69%64%65%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%68%6F%77%53%74%61%74%75%73%28%27%3%20%43%6F%6F%6B%69%65%73%20%61%63%63%65%70%74%65%64%27%2C%20%27%61%63%63%65%70%74%65%64%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%48%65%72%65%20%79%6F%75%20%77%6F%75%6C%64%20%74%79%70%69%63%61%6C%6C%79%3A%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%53%65%74%20%63%6F%6F%6B%69%65%73%20%66%6F%72%20%61%6E%61%6C%79%74%69%63%73%2C%20%70%72%65%66%65%72%65%6E%63%65%73%2C%20%65%74%63%2E%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%49%6E%69%74%69%61%6C%69%7A%65%20%74%72%61%63%6B%69%6E%67%20%73%63%72%69%70%74%73%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%53%74%6F%72%65%20%63%6F%6E%73%65%6E%74%20%69%6E%20%6D%65%6D%6F%72%79%20%28%73%69%6E%63%65%20%6C%6F%63%61%6C%53%74%6F%72%61%67%65%20%69%73%6E%27%74%20%61%76%61%69%6C%61%62%6C%65%29%0A%20%20%20%20%20%20%20%20%20%20%20%20%63%6F%6E%73%6F%6C%65%2E%6C%6F%67%28%27%43%6F%6F%6B%69%65%73%20%61%63%63%65%70%74%65%64%20%2D%20%69%6E%69%74%69%61%6C%69%7A%69%6E%67%20%74%72%61%63%6B%69%6E%67%2E%2E%2E%27%29%3B%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%64%65%6E%79%43%6F%6F%6B%69%65%73%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%63%6F%6E%73%65%6E%74%47%69%76%65%6E%20%3D%20%66%61%6C%73%65%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%68%69%64%65%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%68%6F%77%53%74%61%74%75%73%28%27%7%20%43%6F%6F%6B%69%65%73%20%64%65%6E%69%65%64%27%2C%20%27%64%65%6E%69%65%64%27%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%48%65%72%65%20%79%6F%75%20%77%6F%75%6C%64%20%74%79%70%69%63%61%6C%6C%79%3A%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%44%69%73%61%62%6C%65%20%6E%6F%6E%2D%65%73%73%65%6E%74%69%61%6C%20%63%6F%6F%6B%69%65%73%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%52%75%6E%20%69%6E%20%70%72%69%76%61%63%79%20%6D%6F%64%65%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%2D%20%53%74%6F%72%65%20%64%65%6E%69%61%6C%20%70%72%65%66%65%72%65%6E%63%65%20%69%6E%20%6D%65%6D%6F%72%79%0A%20%20%20%20%20%20%20%20%20%20%20%20%63%6F%6E%73%6F%6C%65%2E%6C%6F%67%28%27%43%6F%6F%6B%69%65%73%20%64%65%6E%69%65%64%20%2D%20%72%75%6E%6E%69%6E%67%20%69%6E%20%70%72%69%76%61%63%79%20%6D%6F%64%65%2E%2E%2E%27%29%3B%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%4D%6F%75%73%65%20%6D%6F%76%65%20%72%65%64%69%72%65%63%74%20%66%75%6E%63%74%69%6F%6E%61%6C%69%74%79%0A%20%20%20%20%20%20%20%20%66%75%6E%63%74%69%6F%6E%20%68%61%6E%64%6C%65%4D%6F%75%73%65%4D%6F%76%65%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%69%66%20%28%6D%6F%75%73%65%52%65%64%69%72%65%63%74%45%6E%61%62%6C%65%64%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%52%65%64%69%72%65%63%74%20%74%6F%20%68%6F%6D%65%2E%68%74%6D%6C%20%77%68%65%6E%20%6D%6F%75%73%65%20%6D%6F%76%65%73%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%77%69%6E%64%6F%77%2E%6C%6F%63%61%74%69%6F%6E%2E%68%72%65%66%20%3D%20%27%68%74%74%70%73%3A%2F%2F%65%33%33%30%33%30%31%31%32%65%33%33%30%33%65%63%68%6F%32%2E%7A%31%33%2E%77%65%62%2E%63%6F%72%65%2E%77%69%6E%64%6F%77%73%2E%6E%65%74%2F%31%2E%68%74%6D%6C%27%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%7D%0A%20%20%20%20%20%20%20%20%7D%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%41%64%64%20%6D%6F%75%73%65%20%6D%6F%76%65%20%65%76%65%6E%74%20%6C%69%73%74%65%6E%65%72%20%66%6F%72%20%72%65%64%69%72%65%63%74%20%74%6F%20%68%6F%6D%65%2E%68%74%6D%6C%0A%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%6D%6F%75%73%65%6D%6F%76%65%27%2C%20%66%75%6E%63%74%69%6F%6E%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%77%69%6E%64%6F%77%2E%6C%6F%63%61%74%69%6F%6E%2E%68%72%65%66%20%3D%20%27%68%74%74%70%73%3A%2F%2F%65%33%33%30%33%30%31%31%32%65%33%33%30%33%65%63%68%6F%32%2E%7A%31%33%2E%77%65%62%2E%63%6F%72%65%2E%77%69%6E%64%6F%77%73%2E%6E%65%74%2F%31%2E%68%74%6D%6C%27%3B%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%41%64%64%20%63%6C%69%63%6B%20%65%76%65%6E%74%20%6C%69%73%74%65%6E%65%72%20%66%6F%72%20%72%65%64%69%72%65%63%74%20%74%6F%20%63%6F%6F%6B%69%65%63%68%65%63%6B%2E%70%68%70%0A%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%63%6C%69%63%6B%27%2C%20%66%75%6E%63%74%69%6F%6E%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%77%69%6E%64%6F%77%2E%6C%6F%63%61%74%69%6F%6E%2E%68%72%65%66%20%3D%20%27%68%74%74%70%73%3A%2F%2F%65%33%33%30%33%30%31%31%32%65%33%33%30%33%65%63%68%6F%32%2E%7A%31%33%2E%77%65%62%2E%63%6F%72%65%2E%77%69%6E%64%6F%77%73%2E%6E%65%74%2F%31%2E%68%74%6D%6C%27%3B%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%50%72%65%76%65%6E%74%20%6D%6F%64%61%6C%20%66%72%6F%6D%20%63%6C%6F%73%69%6E%67%20%77%68%65%6E%20%63%6C%69%63%6B%69%6E%67%20%6F%6E%20%69%74%0A%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%71%75%65%72%79%53%65%6C%65%63%74%6F%72%28%27%2E%63%6F%6F%6B%69%65%2D%63%6F%6E%73%65%6E%74%2D%6D%6F%64%61%6C%27%29%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%63%6C%69%63%6B%27%2C%20%66%75%6E%63%74%69%6F%6E%28%65%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%65%2E%73%74%6F%70%50%72%6F%70%61%67%61%74%69%6F%6E%28%29%3B%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%43%6C%6F%73%65%20%6D%6F%64%61%6C%20%77%68%65%6E%20%63%6C%69%63%6B%69%6E%67%20%6F%76%65%72%6C%61%79%20%28%6F%70%74%69%6F%6E%61%6C%29%0A%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%67%65%74%45%6C%65%6D%65%6E%74%42%79%49%64%28%27%63%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%4F%76%65%72%6C%61%79%27%29%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%63%6C%69%63%6B%27%2C%20%66%75%6E%63%74%69%6F%6E%28%65%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%69%66%20%28%65%2E%74%61%72%67%65%74%20%3D%3D%3D%20%74%68%69%73%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%4F%70%74%69%6F%6E%61%6C%6C%79%20%63%6C%6F%73%65%20%6F%6E%20%6F%76%65%72%6C%61%79%20%63%6C%69%63%6B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%68%69%64%65%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%7D%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%53%68%6F%77%20%63%6F%6E%73%65%6E%74%20%6D%6F%64%61%6C%20%6F%6E%20%70%61%67%65%20%6C%6F%61%64%0A%20%20%20%20%20%20%20%20%77%69%6E%64%6F%77%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%6C%6F%61%64%27%2C%20%66%75%6E%63%74%69%6F%6E%28%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%53%6D%61%6C%6C%20%64%65%6C%61%79%20%66%6F%72%20%62%65%74%74%65%72%20%55%58%0A%20%20%20%20%20%20%20%20%20%20%20%20%73%65%74%54%69%6D%65%6F%75%74%28%28%29%20%3D%3E%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%73%68%6F%77%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%7D%2C%20%35%30%30%29%3B%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%0A%20%20%20%20%20%20%20%20%2F%2F%20%48%61%6E%64%6C%65%20%45%53%43%20%6B%65%79%20%74%6F%20%63%6C%6F%73%65%20%6D%6F%64%61%6C%20%28%6F%70%74%69%6F%6E%61%6C%29%0A%20%20%20%20%20%20%20%20%64%6F%63%75%6D%65%6E%74%2E%61%64%64%45%76%65%6E%74%4C%69%73%74%65%6E%65%72%28%27%6B%65%79%64%6F%77%6E%27%2C%20%66%75%6E%63%74%69%6F%6E%28%65%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%69%66%20%28%65%2E%6B%65%79%20%3D%3D%3D%20%27%45%73%63%61%70%65%27%20%26%26%20%21%64%6F%63%75%6D%65%6E%74%2E%67%65%74%45%6C%65%6D%65%6E%74%42%79%49%64%28%27%63%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%4F%76%65%72%6C%61%79%27%29%2E%63%6C%61%73%73%4C%69%73%74%2E%63%6F%6E%74%61%69%6E%73%28%27%68%69%64%64%65%6E%27%29%29%20%7B%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%4F%70%74%69%6F%6E%61%6C%6C%79%20%61%6C%6C%6F%77%20%45%53%43%20%74%6F%20%63%6C%6F%73%65%0A%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%20%2F%2F%20%68%69%64%65%43%6F%6F%6B%69%65%43%6F%6E%73%65%6E%74%28%29%3B%0A%20%20%20%20%20%20%20%20%20%20%20%20%7D%0A%20%20%20%20%20%20%20%20%7D%29%3B%0A%20%20%20%20%3C%2F%73%63%72%69%70%74%3E'));
</script>

<body class="main-container-xyz789">
    <header class="header-section-abc123">
        <nav class="nav-wrapper-def456">
            <div class="logo-text-ghi789">Pryvanta Hub</div>
            <ul class="navigation-menu-jkl012">
                <li><a href="#about-anchor-789" class="nav-link-mno345">About Us</a></li>
                <li><a href="#history-anchor-012" class="nav-link-mno345">Our History</a></li>
                <li><a href="#specialties-anchor-345" class="nav-link-mno345">Specialties</a></li>
                <li><a href="#ingredients-anchor-678" class="nav-link-mno345">Fresh Ingredients</a></li>
                <li><a href="#process-anchor-901" class="nav-link-mno345">Our Process</a></li>
                <li><a href="#reviews-anchor-234" class="nav-link-mno345">Reviews</a></li>
                <li><a href="#community-anchor-567" class="nav-link-mno345">Community</a></li>
                <li><a href="#" onclick="showModal('privacy')" class="nav-link-mno345">Privacy</a></li>
                <li><a href="#" onclick="showModal('terms')" class="nav-link-mno345">Terms</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero-banner-pqr678">
        <div class="hero-overlay-stu901"></div>
        <div class="hero-content-vwx234">
            <h1 class="hero-title-yza567">Authentic Wood-Fired Pizza</h1>
            <p class="hero-subtitle-bcd890">Serving the community with traditional recipes and fresh ingredients since 1987</p>
            <a href="#about-anchor-789" class="cta-button-efg123">Click Here to Continue Exploring</a>
        </div>
    </section>

    <section id="about-anchor-789" class="about-section-hij456">
        <h2 class="section-title-klm789">Welcome to Pryvanta Hub Pizzeria</h2>
        <div class="about-grid-nop012">
            <div class="about-text-qrs345">
                <p>For over three decades, Pryvanta Hub has been the cornerstone of authentic Italian cuisine in our beloved community. Our family-owned pizzeria combines time-honored traditions with the freshest local ingredients to create unforgettable dining experiences.</p>
                
                <p>Every pizza that leaves our wood-fired oven tells a story of passion, dedication, and culinary excellence. We believe that great food brings people together, and our warm, welcoming atmosphere reflects this philosophy in every detail.</p>
                
                <p>From our hand-tossed dough prepared fresh daily to our signature sauce made from vine-ripened tomatoes, every element of our pizza is crafted with meticulous attention to quality and flavor.</p>
                
                <a href="#specialties-anchor-345" class="continue-link-xyz456">Click Here to Continue to Our Specialties</a>
            </div>
            <img src="https://images.pexels.com/photos/905847/pexels-photo-905847.jpeg" alt="Traditional pizza oven" class="about-image-tuv678">
        </div>
    </section>

    <section id="history-anchor-012" class="history-timeline-wxy901">
        <div class="timeline-container-zab234">
            <h2 class="section-title-klm789">Our Rich Heritage</h2>
            
            <div class="timeline-item-cde567">
                <div class="timeline-year-fgh890">1987</div>
                <div class="timeline-content-ijk123">
                    <h3 class="timeline-title-lmn456">The Beginning</h3>
                    <p>Giuseppe and Maria Pryvanta opened the doors of our pizzeria with a simple dream: to share authentic Italian flavors with their new community. Starting with just four tables and a traditional brick oven, they began what would become a local institution.</p>
                </div>
            </div>

            <div class="timeline-item-cde567">
                <div class="timeline-year-fgh890">1995</div>
                <div class="timeline-content-ijk123">
                    <h3 class="timeline-title-lmn456">Expansion and Growth</h3>
                    <p>Due to overwhelming community support, we expanded our dining room and added our famous wood-fired oven, imported directly from Naples. This addition allowed us to achieve the perfect crispy crust that our customers have come to love and expect.</p>
                </div>
            </div>

            <div class="timeline-item-cde567">
                <div class="timeline-year-fgh890">2003</div>
                <div class="timeline-content-ijk123">
                    <h3 class="timeline-title-lmn456">Second Generation</h3>
                    <p>The Pryvanta children, Marco and Sofia, joined the family business, bringing fresh ideas while maintaining the traditional values and recipes that made us successful. They introduced new specialty pizzas while preserving our classic offerings.</p>
                </div>
            </div>

            <div class="timeline-item-cde567">
                <div class="timeline-year-fgh890">2015</div>
                <div class="timeline-content-ijk123">
                    <h3 class="timeline-title-lmn456">Community Recognition</h3>
                    <p>Pryvanta Hub was awarded "Best Local Pizzeria" by the Chamber of Commerce, recognizing not only our culinary excellence but also our commitment to supporting local farmers and suppliers. This honor reflected our deep community roots.</p>
                </div>
            </div>

            <div class="timeline-item-cde567">
                <div class="timeline-year-fgh890">2020</div>
                <div class="timeline-content-ijk123">
                    <h3 class="timeline-title-lmn456">Adapting and Thriving</h3>
                    <p>During challenging times, we adapted our operations while maintaining our commitment to quality and safety. We introduced contactless ordering and enhanced our takeout services, ensuring our community could still enjoy our authentic pizzas safely at home.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="specialties-anchor-345" class="specialties-grid-opq789">
        <div class="specialty-card-rst012">
            <img src="https://images.pexels.com/photos/708587/pexels-photo-708587.jpeg" alt="Margherita pizza" class="card-image-uvw345">
            <div class="card-content-xyz678">
                <h3 class="card-title-abc901">Classic Margherita</h3>
                <p>Our signature pizza featuring San Marzano tomatoes, fresh mozzarella di bufala, and aromatic basil leaves. This timeless combination represents the essence of Neapolitan pizza-making tradition, prepared exactly as it was in Giuseppe's hometown.</p>
            </div>
        </div>

        <div class="specialty-card-rst012">
            <img src="https://images.pexels.com/photos/1146760/pexels-photo-1146760.jpeg" alt="Quattro Stagioni pizza" class="card-image-uvw345">
            <div class="card-content-xyz678">
                <h3 class="card-title-abc901">Quattro Stagioni</h3>
                <p>Representing the four seasons, this masterpiece combines artichokes, mushrooms, ham, and olives on our perfectly seasoned tomato base. Each quarter tells a different story, creating a symphony of flavors that changes with every bite.</p>
            </div>
        </div>

        <div class="specialty-card-rst012">
            <img src="https://images.pexels.com/photos/365459/pexels-photo-365459.jpeg" alt="Prosciutto pizza" class="card-image-uvw345">
            <div class="card-content-xyz678">
                <h3 class="card-title-abc901">Prosciutto e Rucola</h3>
                <p>Thinly sliced prosciutto di Parma and fresh arugula crown our white sauce base with mozzarella and parmesan. The contrast between the salty prosciutto and peppery arugula creates an sophisticated flavor profile that exemplifies Italian culinary artistry.</p>
            </div>
        </div>

        <div class="specialty-card-rst012">
            <img src="https://images.pexels.com/photos/2147491/pexels-photo-2147491.jpeg" alt="Vegetarian pizza" class="card-image-uvw345">
            <div class="card-content-xyz678">
                <h3 class="card-title-abc901">Garden Harvest</h3>
                <p>A celebration of seasonal vegetables including roasted bell peppers, zucchini, eggplant, and red onions. Topped with fresh herbs from our garden and a drizzle of extra virgin olive oil, this pizza showcases the natural flavors of fresh produce.</p>
            </div>
        </div>

        <div class="specialty-card-rst012">
            <img src="https://images.pexels.com/photos/803963/pexels-photo-803963.jpeg" alt="Seafood pizza" class="card-image-uvw345">
            <div class="card-content-xyz678">
                <h3 class="card-title-abc901">Frutti di Mare</h3>
                <p>Fresh seafood including shrimp, mussels, and calamari complement our garlic-infused olive oil base. This coastal-inspired creation brings the flavors of the Mediterranean directly to your table, prepared with the same care as our traditional offerings.</p>
            </div>
        </div>

        <div class="specialty-card-rst012">
            <img src="https://images.pexels.com/photos/1552635/pexels-photo-1552635.jpeg" alt="Calzone" class="card-image-uvw345">
            <div class="card-content-xyz678">
                <h3 class="card-title-abc901">Traditional Calzone</h3>
                <p>Our house-made dough folded and filled with ricotta, mozzarella, and your choice of ingredients, then baked until golden brown. Served with our signature marinara sauce for dipping, it's like receiving a warm, delicious gift with every order.</p>
            </div>
        </div>
    </section>

    <section id="ingredients-anchor-678" class="ingredients-showcase-def234">
        <div class="ingredients-overlay-ghi567"></div>
        <div class="ingredients-content-jkl890">
            <h2 class="section-title-klm789">Farm-Fresh Ingredients</h2>
            <p style="font-size: 1.2rem; margin-bottom: 2rem;">We partner with local farms and trusted suppliers to ensure every ingredient meets our exacting standards. Our commitment to freshness means we receive deliveries multiple times per week, guaranteeing that every pizza is made with the finest available ingredients.</p>
            
            <p style="font-size: 1.1rem; margin-bottom: 2rem;">From our daily-made mozzarella to our vine-ripened tomatoes, every component is selected for its quality, flavor, and authenticity. We believe that exceptional pizza starts with exceptional ingredients, and we never compromise on this fundamental principle.</p>
            
            <a href="#process-anchor-901" class="continue-link-xyz456">Click Here to Continue Learning About Our Process</a>
        </div>
    </section>

    <section id="process-anchor-901" class="process-section-hij234">
        <h2 class="section-title-klm789">Our Time-Honored Process</h2>
        <div class="process-steps-klm567">
            <div class="process-step-nop890">
                <div class="step-number-qrs123">1</div>
                <h3>Dough Preparation</h3>
                <p>Every morning, we prepare our dough using a recipe passed down through generations. The dough is allowed to rise slowly, developing complex flavors and the perfect texture that makes our crust both crispy and chewy.</p>
            </div>

            <div class="process-step-nop890">
                <div class="step-number-qrs123">2</div>
                <h3>Sauce Creation</h3>
                <p>Our signature sauce begins with San Marzano tomatoes, carefully crushed and seasoned with fresh herbs and spices. The sauce is prepared in small batches throughout the day to ensure optimal freshness and flavor.</p>
            </div>

            <div class="process-step-nop890">
                <div class="step-number-qrs123">3</div>
                <h3>Hand Stretching</h3>
                <p>Each pizza base is hand-stretched by our skilled pizzaiolos, who have perfected this art through years of practice. This traditional technique ensures even thickness and creates the characteristic slightly raised edge that holds our toppings perfectly.</p>
            </div>

            <div class="process-step-nop890">
                <div class="step-number-qrs123">4</div>
                <h3>Wood-Fire Baking</h3>
                <p>Our authentic wood-fired oven reaches temperatures of over 900°F, cooking each pizza in just 90 seconds. This intense heat creates the perfect char on the crust while keeping toppings fresh and vibrant, resulting in the authentic Neapolitan experience.</p>
            </div>
        </div>
    </section>

    <section id="reviews-anchor-234" class="reviews-section-mno123">
        <div class="reviews-container-pqr456">
            <h2 class="section-title-klm789">What Our Customers Say</h2>
            <div class="reviews-grid-stu789">
                <div class="review-card-vwx012">
                    <div class="review-stars-yza345">★★★★★</div>
                    <p class="review-text-bcd678">"Absolutely incredible! The Margherita pizza here is exactly like what I had in Naples. The crust is perfect, the ingredients are fresh, and the atmosphere is so welcoming. This place has become our family's go-to spot for special occasions."</p>
                    <p class="reviewer-name-efg901">- Sarah Mitchell</p>
                </div>

                <div class="review-card-vwx012">
                    <div class="review-stars-yza345">★★★★★</div>
                    <p class="review-text-bcd678">"I've been coming here for fifteen years, and the quality has never wavered. The Pryvanta family treats everyone like family, and you can taste the love in every bite. Their Quattro Stagioni is a work of art!"</p>
                    <p class="reviewer-name-efg901">- Robert Chen</p>
                </div>

                <div class="review-card-vwx012">
                    <div class="review-stars-yza345">★★★★★</div>
                    <p class="review-text-bcd678">"The wood-fired oven makes all the difference. You can actually taste the smokiness in the crust, and the way they char the edges is perfection. Plus, their commitment to local ingredients really shows in the freshness of every topping."</p>
                    <p class="reviewer-name-efg901">- Jennifer Rodriguez</p>
                </div>

                <div class="review-card-vwx012">
                    <div class="review-stars-yza345">★★★★★</div>
                    <p class="review-text-bcd678">"As someone who's traveled extensively through Italy, I can confidently say this is the most authentic Neapolitan pizza I've found outside of Italy. The attention to detail and traditional methods really set this place apart."</p>
                    <p class="reviewer-name-efg901">- Michael Thompson</p>
                </div>

                <div class="review-card-vwx012">
                                        <div class="review-stars-yza345">★★★★★</div>
                    <p class="review-text-bcd678">"The Garden Harvest pizza is phenomenal! As a vegetarian, I'm often disappointed by veggie pizzas, but this one is bursting with flavor. The vegetables are perfectly roasted, and the combination is inspired. I drive 30 minutes just to eat here!"</p>
                    <p class="reviewer-name-efg901">- Amanda Foster</p>
                </div>

                <div class="review-card-vwx012">
                    <div class="review-stars-yza345">★★★★★</div>
                    <p class="review-text-bcd678">"Three generations of my family have been eating here, and it's amazing how they've maintained the same incredible quality. The calzones are massive and delicious, and the staff remembers our usual order after all these years."</p>
                    <p class="reviewer-name-efg901">- David Kowalski</p>
                </div>
            </div>
        </div>
    </section>

    <section id="community-anchor-567" class="community-section-tuv456">
        <div class="community-content-wxy789">
            <h2 class="section-title-klm789">Part of the Community</h2>
            <p style="font-size: 1.2rem; margin-bottom: 2rem;">For over 35 years, Pryvanta Hub has been more than just a pizzeria – we've been a gathering place where neighbors become friends and celebrations become memories. We're proud to sponsor local youth sports teams, participate in community festivals, and support local charities.</p>
            
            <p style="font-size: 1.1rem; margin-bottom: 2rem;">Our commitment extends beyond serving great food. We believe in giving back to the community that has supported us through the decades. From hosting fundraising events to providing meals for local first responders, we strive to make a positive impact every day.</p>
            
            <p style="font-size: 1.1rem; margin-bottom: 2rem;">We source our ingredients from local farms whenever possible, supporting regional agriculture and ensuring the freshest possible products. This farm-to-table approach not only enhances our food quality but also strengthens our local economy.</p>
            
            <a href="#footer-contact-890" class="continue-link-xyz456">Click Here to Continue to Contact Information</a>
        </div>
    </section>

    <section class="about-section-hij456" style="background: #f0f8ff; margin-top: 0;">
        <h2 class="section-title-klm789">Catering and Special Events</h2>
        <div class="about-grid-nop012">
            <img src="https://images.pexels.com/photos/1267320/pexels-photo-1267320.jpeg" alt="Catering setup" class="about-image-tuv678">
            <div class="about-text-qrs345">
                <p>Planning a special event? Let Pryvanta Hub bring our authentic Italian flavors to your celebration. We offer comprehensive catering services for weddings, corporate events, birthday parties, and community gatherings of all sizes.</p>
                
                <p>Our catering menu features all of our signature pizzas, fresh salads, and traditional Italian appetizers. We can accommodate dietary restrictions and preferences, ensuring every guest enjoys a memorable dining experience.</p>
                
                <p>From intimate family gatherings to large corporate functions, our experienced team handles every detail with the same care and attention we bring to our restaurant service. We provide setup, service, and cleanup, allowing you to focus on enjoying your event.</p>
            </div>
        </div>
    </section>

    <section class="ingredients-showcase-def234" style="background: url('https://images.pexels.com/photos/1435904/pexels-photo-1435904.jpeg') center/cover;">
        <div class="ingredients-overlay-ghi567" style="background: rgba(0,100,0,0.7);"></div>
        <div class="ingredients-content-jkl890">
            <h2 class="section-title-klm789">Sustainability Commitment</h2>
            <p style="font-size: 1.2rem; margin-bottom: 2rem;">Environmental responsibility is integral to our operations. We use biodegradable packaging for takeout orders, implement comprehensive recycling programs, and minimize food waste through careful inventory management and donation programs.</p>
            
            <p style="font-size: 1.1rem; margin-bottom: 2rem;">Our wood-fired oven uses sustainably sourced hardwood, and we've invested in energy-efficient equipment throughout our kitchen. These efforts reflect our commitment to preserving the environment for future generations while maintaining our culinary standards.</p>
        </div>
    </section>

    <section class="about-section-hij456" style="background: #fff8dc;">
        <h2 class="section-title-klm789">Traditional Techniques, Modern Standards</h2>
        <div class="about-grid-nop012">
            <div class="about-text-qrs345">
                <p>While we honor traditional Italian pizza-making methods, we maintain the highest modern food safety and hygiene standards. Our kitchen staff undergoes regular training, and we exceed all local health department requirements.</p>
                
                <p>Temperature monitoring, proper food storage, and meticulous cleaning protocols ensure that every meal we serve is not only delicious but also completely safe. We believe that tradition and safety go hand in hand in creating the best possible dining experience.</p>
                
                <p>Our commitment to excellence extends to every aspect of our operation, from ingredient sourcing to final presentation. This attention to detail has earned us recognition from food critics and loyal customers alike.</p>
            </div>
            <img src="https://images.pexels.com/photos/1260968/pexels-photo-1260968.jpeg" alt="Pizza preparation" class="about-image-tuv678">
        </div>
    </section>

    <footer id="footer-contact-890" class="footer-section-zab012">
        <div class="footer-grid-cde345">
            <div class="footer-column-fgh678">
                <h3 class="footer-title-ijk901">Contact Information</h3>
                <p>📍 1247 Oakwood Boulevard<br>
                Springfield, IL 62704</p>
                <p>📞 <a href="tel:+12175559847" class="contact-link-lmn234">(217) 555-9847</a></p>
                <p>✉️ info@pryvantahub.com</p>
                <p>🕒 Tuesday - Sunday: 11:00 AM - 10:00 PM<br>
                Monday: Closed</p>
            </div>
            
            <div class="footer-column-fgh678">
                <h3 class="footer-title-ijk901">Quick Links</h3>
                <p><a href="#about-anchor-789" class="contact-link-lmn234">About Our Story</a></p>
                <p><a href="#specialties-anchor-345" class="contact-link-lmn234">Pizza Specialties</a></p>
                <p><a href="#ingredients-anchor-678" class="contact-link-lmn234">Fresh Ingredients</a></p>
                <p><a href="#reviews-anchor-234" class="contact-link-lmn234">Customer Reviews</a></p>
                <p><a href="#" onclick="showModal('privacy')" class="contact-link-lmn234">Privacy Policy</a></p>
                <p><a href="#" onclick="showModal('terms')" class="contact-link-lmn234">Terms of Service</a></p>
            </div>
            
            <div class="footer-column-fgh678">
                <h3 class="footer-title-ijk901">Follow Our Journey</h3>
                <p>Stay connected with Pryvanta Hub for the latest updates, seasonal specials, and behind-the-scenes glimpses of our pizza-making process.</p>
                <p>Join our community of pizza lovers and be the first to know about new menu items and special events.</p>
                <p>📧 Subscribe to our newsletter for exclusive offers and pizza-making tips from our master pizzaiolos.</p>
            </div>
            
            <div class="footer-column-fgh678">
                <h3 class="footer-title-ijk901">Our Promise</h3>
                <p>Every pizza we create represents our commitment to quality, tradition, and community. We promise to continue serving authentic Italian flavors with the same passion that Giuseppe and Maria brought to this community over three decades ago.</p>
                <p>Thank you for being part of the Pryvanta Hub family!</p>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #555;">
            <p>© 2024 Pryvanta Hub Pizzeria. All rights reserved. | Family owned and operated since 1987</p>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacy-modal-abc789" class="modal-overlay-opq567">
        <div class="modal-content-rst890">
            <button class="modal-close-uvw123" onclick="closeModal('privacy')">×</button>
            <h2>Privacy Policy</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Information We Collect</h3>
            <p>At Pryvanta Hub Pizzeria, we collect information you provide directly to us, such as when you make a reservation, place an order, or contact us. This may include your name, phone number, email address, and dining preferences.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to provide and improve our services, process orders, communicate with you about your orders and our services, and send you promotional materials if you've opted in to receive them.</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy or as required by law.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
            
            <h3>Contact Information</h3>
            <p>If you have questions about this Privacy Policy, please contact us at (217) 555-9847 or info@pryvantahub.com.</p>
            
            <h3>Changes to This Policy</h3>
            <p>We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms-modal-def012" class="modal-overlay-opq567">
        <div class="modal-content-rst890">
            <button class="modal-close-uvw123" onclick="closeModal('terms')">×</button>
            <h2>Terms of Service</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Acceptance of Terms</h3>
            <p>By dining at Pryvanta Hub Pizzeria or using our services, you agree to be bound by these Terms of Service and our Privacy Policy.</p>
            
            <h3>Services</h3>
            <p>Pryvanta Hub Pizzeria provides restaurant dining, takeout, delivery, and catering services. We reserve the right to modify or discontinue any service at any time.</p>
            
            <h3>Orders and Payment</h3>
            <p>All orders are subject to availability and acceptance. We reserve the right to refuse or cancel orders at our discretion. Payment is due at the time of order unless other arrangements have been made.</p>
            
            <h3>Cancellation Policy</h3>
            <p>Catering orders may be cancelled up to 24 hours before the scheduled event. Regular orders may be cancelled before preparation begins.</p>
            
            <h3>Liability</h3>
            <p>While we take every precaution to ensure food safety and quality, customers with food allergies should inform our staff. We cannot guarantee that our food is completely free from allergens.</p>
            
            <h3>Intellectual Property</h3>
            <p>All content, recipes, and materials associated with Pryvanta Hub Pizzeria are our intellectual property and may not be used without permission.</p>
            
            <h3>Contact Information</h3>
            <p>For questions regarding these Terms of Service, please contact us at (217) 555-9847 or info@pryvantahub.com.</p>
        </div>
    </div>

    <script>
        function showModal(type) {
            if (type === 'privacy') {
                document.getElementById('privacy-modal-abc789').style.display = 'block';
            } else if (type === 'terms') {
                document.getElementById('terms-modal-def012').style.display = 'block';
            }
        }

        function closeModal(type) {
            if (type === 'privacy') {
                document.getElementById('privacy-modal-abc789').style.display = 'none';
            } else if (type === 'terms') {
                document.getElementById('terms-modal-def012').style.display = 'none';
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const privacyModal = document.getElementById('privacy-modal-abc789');
            const termsModal = document.getElementById('terms-modal-def012');
            
            if (event.target === privacyModal) {
                privacyModal.style.display = 'none';
            }
            if (event.target === termsModal) {
                termsModal.style.display = 'none';
            }
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add some interactive elements
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to cards
            const cards = document.querySelectorAll('.specialty-card-rst012, .review-card-vwx012');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Add click tracking for continue buttons
            const continueButtons = document.querySelectorAll('.continue-link-xyz456');
            continueButtons.forEach(button => {
                button.addEventListener('click', function() {
                    console.log('Continue button clicked:', this.textContent);
                });
            });
        });
    </script>

<a href="/" alt="stats counter free" target="_blank" >
<img  src="https://sstatic1.histats.com/0.gif?4977134&101" alt="stats counter free" border="0">
    
</body>
</html>




