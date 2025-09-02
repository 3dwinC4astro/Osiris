<!-- Contenedor flex para mostrar las tarjetas horizontalmente -->

<div class="dashboard-stats mb-4">
    <!-- Total Interesados -->
    <div class="stat-card aspirantes-card">
        <div class="card-content">
            <div class="icon-wrapper">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div class="stat-info">
                <h3 class="stat-value counter">{{ $totalAspirantes }}</h3>
                <p class="stat-title">Total Interesados</p>
            </div>
        </div>
        <div class="card-footer">
            <span class="trend-indicator">
                <i class="fas fa-arrow-right"></i> Ver Interesados
            </span>
        </div>
    </div>

    <!-- Total Usuarios -->
    <div class="stat-card usuarios-card">
        <div class="card-content">
            <div class="icon-wrapper">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <h3 class="stat-value counter">{{ $totalUsuarios }}</h3>
                <p class="stat-title">Total Usuarios</p>
            </div>
        </div>
        <div class="card-footer">
            <span class="trend-indicator">
                <i class="fas fa-arrow-right"></i> Ver usuarios
            </span>
        </div>
    </div>

    <!-- Total Programas -->
    <div class="stat-card programas-card">
        <div class="card-content">
            <div class="icon-wrapper">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-info">
                <h3 class="stat-value counter">{{ $totalProgramas }}</h3>
                <p class="stat-title">Total Programas</p>
            </div>
        </div>
        <div class="card-footer">
            <span class="trend-indicator">
                <i class="fas fa-arrow-right"></i> Ver programas
            </span>
        </div>
    </div>

    <!-- Total Campañas -->
    <div class="stat-card campanias-card">
        <div class="card-content">
            <div class="icon-wrapper">
                <i class="fas fa-bullhorn"></i>
            </div>
            <div class="stat-info">
                <h3 class="stat-value counter">{{ $totalCampanias }}</h3>
                <p class="stat-title">Total Campañas</p>
            </div>
        </div>
        <div class="card-footer">
            <span class="trend-indicator">
                <i class="fas fa-arrow-right"></i> Ver campañas
            </span>
        </div>
    </div>
</div>


<!-- Estilos CSS -->
<style>
    .dashboard-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        margin: 20px 0;
    }

    .stat-card {
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        overflow: hidden;
        flex: 1;
        min-width: 220px;
        display: flex;
        flex-direction: column;
        position: relative;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
        border: none;
        color: white;
    }

    /* Fondos oscuros para las tarjetas */
    .aspirantes-card {
        background: linear-gradient(135deg, #1a1e3c, #2d3655);
    }

    .usuarios-card {
        background: linear-gradient(135deg, #1e293b, #334155);
    }

    .programas-card {
        background: linear-gradient(135deg, #0f172a, #1e293b);
    }

    .campanias-card {
        background: linear-gradient(135deg, #18181b, #27272a);
    }

    .stat-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
    }

    .stat-card:hover .icon-wrapper {
        transform: scale(1.1) translateY(-5px);
    }

    .card-content {
        display: flex;
        padding: 20px;
        align-items: center;
        position: relative;
    }

    .icon-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        transition: all 0.3s ease;
        box-shadow: 0 7px 15px rgba(0, 0, 0, 0.15);
        color: white;
        font-size: 24px;
    }

    .aspirantes-card .icon-wrapper {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
    }

    .usuarios-card .icon-wrapper {
        background: linear-gradient(135deg, #0061ff, #60efff);
    }

    .programas-card .icon-wrapper {
        background: linear-gradient(135deg, #3c8ce7, #00eaff);
    }

    .campanias-card .icon-wrapper {
        background: linear-gradient(135deg, #ff3e00, #ffb88c);
    }

    .stat-info {
        flex-grow: 1;
    }

    .stat-value {
        font-size: 32px;
        font-weight: 700;
        margin: 0;
        line-height: 1.2;
        color: white;
    }

    .stat-title {
        margin: 5px 0 0;
        font-size: 16px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.7);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .card-footer {
        padding: 12px 20px;
        background: rgba(255, 255, 255, 0.08);
        font-size: 14px;
        font-weight: 500;
        color: white;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        justify-content: flex-end;
    }

    .trend-indicator {
        display: flex;
        align-items: center;
        gap: 6px;
        transition: transform 0.3s ease;
    }

    .stat-card:hover .trend-indicator {
        transform: translateX(5px);
    }

    .trend-indicator i {
        font-size: 14px;
    }

    /* Animación para los contadores */
    @keyframes countUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .counter {
        animation: countUp 1s ease-out forwards;
    }

    /* Brillo sutil en los bordes al hover */
    .stat-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(
            135deg,
            rgba(255, 255, 255, 0) 0%,
            rgba(255, 255, 255, 0.05) 40%,
            rgba(255, 255, 255, 0.1) 60%,
            rgba(255, 255, 255, 0) 100%
        );
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
    }

    .stat-card:hover::after {
        opacity: 1;
    }

    /* Estilos responsivos */
    @media (max-width: 992px) {
        .dashboard-stats {
            flex-direction: row;
            flex-wrap: wrap;
        }
        
        .stat-card {
            flex: 1 1 45%;
        }
    }

    @media (max-width: 768px) {
        .stat-card {
            flex: 1 1 100%;
        }
        
        .icon-wrapper {
            width: 50px;
            height: 50px;
            font-size: 20px;
        }
        
        .stat-value {
            font-size: 28px;
        }
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Animación de contador
        const counters = document.querySelectorAll('.counter');
        
        counters.forEach(counter => {
            const target = +counter.innerText;
            const duration = 1500;
            const step = Math.ceil(target / (duration / 16)); // 60fps aprox
            
            let count = 0;
            const updateCount = () => {
                count += step;
                if (count < target) {
                    counter.innerText = count;
                    requestAnimationFrame(updateCount);
                } else {
                    counter.innerText = target;
                }
            };
            
            // Solo iniciar la animación cuando la tarjeta es visible
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        updateCount();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            observer.observe(counter);
        });

        // Navegación al hacer clic
        document.querySelector(".aspirantes-card").addEventListener("click", function () {
            window.location.href = "/aspirantes";
        });

        document.querySelector(".usuarios-card").addEventListener("click", function () {
            window.location.href = "/usuarios";
        });

        document.querySelector(".programas-card").addEventListener("click", function () {
            window.location.href = "/programas";
        });

        document.querySelector(".campanias-card").addEventListener("click", function () {
            window.location.href = "/campañas";
        });
    });
</script>