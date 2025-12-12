<x-app-layout>
    @push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0ea5e9; 
            --text-main: #1e293b;
            --text-light: #64748b;
            --bg-app: #f8fafc;
        }

        body { background-color: var(--bg-app); background-image: none; }

        
        .hero {
            background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)), url('{{ asset("images/mariscos.jpg") }}');
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            border-radius: 0 0 50% 50% / 20px; 
            margin-bottom: 50px;
        }

        .hero h1 {
            font-size: 4em;
            font-weight: 800;
            text-shadow: 0 4px 10px rgba(0,0,0,0.5);
            margin: 0;
        }

        .hero p {
            font-size: 1.5em;
            font-weight: 300;
            opacity: 0.9;
        }

        /* Contenedor Principal */
        .content-wrapper {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px 60px 20px;
        }

        
        .about-section {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            margin-bottom: 40px;
            display: flex;
            gap: 40px;
            align-items: center;
        }

        .about-text { flex: 1; }
        .about-text h2 { color: var(--primary); font-size: 2em; margin-bottom: 20px; font-weight: 700; }
        .about-text p { color: var(--text-light); line-height: 1.8; font-size: 1.1em; margin-bottom: 20px; }
        
        .about-img { flex: 1; }
        .about-img img { 
            width: 100%; 
            border-radius: 15px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
            transition: transform 0.3s;
        }
        .about-img img:hover { transform: scale(1.03); }

        
        .quote-box {
            text-align: center;
            margin: 60px 0;
            position: relative;
        }
        .quote-box i { font-size: 3em; color: #cbd5e1; margin-bottom: 20px; }
        .quote-text { font-size: 1.8em; font-style: italic; color: var(--text-main); font-weight: 600; }
        
        
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .value-card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            text-align: center;
            border: 1px solid #e2e8f0;
            transition: transform 0.3s;
        }
        .value-card:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .value-icon { 
            width: 70px; height: 70px; 
            background: #e0f2fe; color: var(--primary);
            border-radius: 50%; 
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8em; margin: 0 auto 20px auto;
        }
        .value-card h3 { font-size: 1.2em; margin-bottom: 10px; color: var(--text-main); }

        
        .btn-back-floating {
            position: fixed;
            top: 30px;
            left: 30px;
            background: white;
            color: var(--text-main);
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            z-index: 100;
            transition: all 0.3s;
        }
        .btn-back-floating:hover { background: var(--primary); color: white; }

        
        @media (max-width: 768px) {
            .about-section { flex-direction: column; }
            .hero h1 { font-size: 2.5em; }
        }
    </style>
    @endpush

    <a href="{{ route('dashboard') }}" class="btn-back-floating">
        <i class="fas fa-arrow-left"></i> Menú
    </a>

    <div class="hero">
        <div>
            <h1>Don Camarón</h1>
            <p>Sabor del Pacífico en cada bocado</p>
        </div>
    </div>

    <div class="content-wrapper">
        
        <div class="about-section">
            <div class="about-text">
                <h2>Nuestra Historia</h2>
                <p>
                    En <strong>Don Camarón</strong>, nuestra misión es llevar los sabores más frescos y auténticos del mar directamente a tu mesa. Desde nuestros humildes comienzos, nos hemos dedicado a celebrar la riqueza culinaria de los mares, transformando ingredientes de la más alta calidad en experiencias gastronómicas memorables.
                </p>
                <p>
                    Nuestro restaurante es un homenaje a la tradición sinaloense, combinando recetas familiares con un toque moderno.
                </p>
            </div>
            <div class="about-img">
                <img src="{{ asset('images/doncamaro.jpg') }}" alt="Restaurante">
            </div>
        </div>

        <div class="quote-box">
            <i class="fas fa-quote-left"></i>
            <p class="quote-text">"Don Camarón: donde el sabor del mar cobra vida en cada plato."</p>
        </div>

        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-heart"></i></div>
                <h3>Pasión</h3>
                <p>Cocinamos con amor y respeto por el producto, garantizando el mejor sabor.</p>
            </div>
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-fish"></i></div>
                <h3>Frescura</h3>
                <p>Seleccionamos los mejores mariscos del Pacífico cada mañana.</p>
            </div>
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-users"></i></div>
                <h3>Familia</h3>
                <p>Un ambiente cálido donde cada cliente es tratado como parte de nuestra familia.</p>
            </div>
        </div>

    </div>

</x-app-layout>