// Galaxy Canvas Animation
document.addEventListener('DOMContentLoaded', function() {
    // Add floating blobs
    const galaxyScope = document.querySelector('.pendaftar-galaxy-scope');
    if (galaxyScope) {
        const blob1 = document.createElement('div');
        blob1.className = 'floating-blob blob-1';
        const blob2 = document.createElement('div');
        blob2.className = 'floating-blob blob-2';
        const blob3 = document.createElement('div');
        blob3.className = 'floating-blob blob-3';
        
        galaxyScope.insertBefore(blob1, galaxyScope.firstChild);
        galaxyScope.insertBefore(blob2, galaxyScope.firstChild);
        galaxyScope.insertBefore(blob3, galaxyScope.firstChild);
    }
    
    // Create twinkle stars
    createTwinkleStars();
    
    const canvas = document.getElementById('galaxy-canvas');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    let particles = [];
    let animationId;
    
    // Set canvas size
    function resizeCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);
    
    // Particle class
    class Particle {
        constructor() {
            this.x = Math.random() * canvas.width;
            this.y = Math.random() * canvas.height;
            this.size = Math.random() * 2 + 0.5;
            this.speedX = (Math.random() - 0.5) * 0.5;
            this.speedY = (Math.random() - 0.5) * 0.5;
            this.opacity = Math.random() * 0.5 + 0.3;
            this.twinkleSpeed = Math.random() * 0.02 + 0.01;
            this.twinkleDirection = 1;
        }
        
        update() {
            this.x += this.speedX;
            this.y += this.speedY;
            
            // Wrap around screen
            if (this.x > canvas.width) this.x = 0;
            if (this.x < 0) this.x = canvas.width;
            if (this.y > canvas.height) this.y = 0;
            if (this.y < 0) this.y = canvas.height;
            
            // Twinkle effect
            this.opacity += this.twinkleSpeed * this.twinkleDirection;
            if (this.opacity >= 1 || this.opacity <= 0.3) {
                this.twinkleDirection *= -1;
            }
        }
        
        draw() {
            ctx.fillStyle = `rgba(255, 255, 255, ${this.opacity})`;
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
            ctx.fill();
            
            // Add glow
            ctx.shadowBlur = 10;
            ctx.shadowColor = 'rgba(255, 255, 255, 0.5)';
        }
    }
    
    // Create particles
    function initParticles() {
        particles = [];
        const particleCount = Math.min(150, Math.floor((canvas.width * canvas.height) / 10000));
        for (let i = 0; i < particleCount; i++) {
            particles.push(new Particle());
        }
    }
    
    // Animation loop
    function animate() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        // Draw gradient background
        const gradient = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
        gradient.addColorStop(0, '#020617');
        gradient.addColorStop(0.5, '#581c87');
        gradient.addColorStop(1, '#0f172a');
        ctx.fillStyle = gradient;
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        // Update and draw particles
        particles.forEach(particle => {
            particle.update();
            particle.draw();
        });
        
        // Draw connections between nearby particles
        ctx.shadowBlur = 0;
        particles.forEach((particle, i) => {
            particles.slice(i + 1).forEach(otherParticle => {
                const dx = particle.x - otherParticle.x;
                const dy = particle.y - otherParticle.y;
                const distance = Math.sqrt(dx * dx + dy * dy);
                
                if (distance < 100) {
                    ctx.strokeStyle = `rgba(138, 43, 226, ${0.2 * (1 - distance / 100)})`;
                    ctx.lineWidth = 0.5;
                    ctx.beginPath();
                    ctx.moveTo(particle.x, particle.y);
                    ctx.lineTo(otherParticle.x, otherParticle.y);
                    ctx.stroke();
                }
            });
        });
        
        animationId = requestAnimationFrame(animate);
    }
    
    // Initialize and start animation
    initParticles();
    animate();
    
    // Pause animation when tab is not visible
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            cancelAnimationFrame(animationId);
        } else {
            animate();
        }
    });
});

// Create Twinkle Stars
function createTwinkleStars() {
    const galaxyScope = document.querySelector('.pendaftar-galaxy-scope');
    if (!galaxyScope) return;
    
    const starCount = Math.max(50, Math.floor(window.innerWidth / 15));
    
    for (let i = 0; i < starCount; i++) {
        const star = document.createElement('div');
        const x = Math.random() * 100;
        const y = Math.random() * 100;
        const size = Math.random() * 3 + 0.5;
        const duration = Math.random() * 3 + 2;
        const delay = Math.random() * 2;
        
        star.className = 'twinkle-star';
        star.style.cssText = `
            left: ${x}%;
            top: ${y}%;
            width: ${size}px;
            height: ${size}px;
            box-shadow: 0 0 ${size * 3}px rgba(139, 92, 246, 0.8);
            animation-duration: ${duration}s;
            animation-delay: ${delay}s;
        `;
        
        galaxyScope.appendChild(star);
    }
}

// Recreate stars on resize
window.addEventListener('resize', function() {
    const stars = document.querySelectorAll('.twinkle-star');
    stars.forEach(star => star.remove());
    createTwinkleStars();
});
    
    // Mouse interaction
    let mouseX = 0;
    let mouseY = 0;
    
    if (canvas) {
    canvas.addEventListener('mousemove', function(e) {
        mouseX = e.clientX;
        mouseY = e.clientY;
        
        particles.forEach(particle => {
            const dx = mouseX - particle.x;
            const dy = mouseY - particle.y;
            const distance = Math.sqrt(dx * dx + dy * dy);
            
            if (distance < 100) {
                particle.x -= dx / distance * 2;
                particle.y -= dy / distance * 2;
            }
        });
    });
    }
});

// Smooth scroll reveal animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe all cards
document.querySelectorAll('.pendaftar-galaxy-scope .bg-white').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(card);
});

// Add ripple effect to buttons
document.querySelectorAll('.pendaftar-galaxy-scope button, .pendaftar-galaxy-scope a[class*="inline-flex"]').forEach(button => {
    button.addEventListener('click', function(e) {
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.style.position = 'absolute';
        ripple.style.borderRadius = '50%';
        ripple.style.background = 'rgba(255, 255, 255, 0.5)';
        ripple.style.transform = 'scale(0)';
        ripple.style.animation = 'ripple-effect 0.6s ease-out';
        ripple.style.pointerEvents = 'none';
        
        this.style.position = 'relative';
        this.style.overflow = 'hidden';
        this.appendChild(ripple);
        
        setTimeout(() => ripple.remove(), 600);
    });
});

// Add ripple animation
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple-effect {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Parallax effect for cards
let ticking = false;

window.addEventListener('scroll', function() {
    if (!ticking) {
        window.requestAnimationFrame(function() {
            const scrolled = window.pageYOffset;
            
            document.querySelectorAll('.pendaftar-galaxy-scope .bg-white').forEach((card, index) => {
                const speed = 0.05 * (index % 3 + 1);
                const yPos = -(scrolled * speed);
                card.style.transform = `translateY(${yPos}px)`;
            });
            
            ticking = false;
        });
        
        ticking = true;
    }
});

// Add loading state to buttons
document.querySelectorAll('.pendaftar-galaxy-scope form').forEach(form => {
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn && !submitBtn.disabled) {
            submitBtn.disabled = true;
            submitBtn.classList.add('loading');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
            
            // Re-enable after 5 seconds as fallback
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.classList.remove('loading');
                submitBtn.innerHTML = originalText;
            }, 5000);
        }
    });
});

// Notification animation
document.querySelectorAll('.pendaftar-galaxy-scope [role="alert"]').forEach((alert, index) => {
    alert.style.animation = `slide-in-down 0.5s ease-out ${index * 0.1}s backwards`;
});

// Auto-hide alerts after 5 seconds
setTimeout(() => {
    document.querySelectorAll('.pendaftar-galaxy-scope [role="alert"]').forEach(alert => {
        alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-20px)';
        setTimeout(() => alert.remove(), 500);
    });
}, 5000);

// Add hover sound effect (optional, can be removed if not needed)
const hoverSound = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIGGS57OihUBELTKXh8bllHAU2jdXvzn0pBSh+zPDajzsKElyx6OyrWBQLSKDf8sFuIwUugc3y2Ik2CBhku+zooVARC0yl4fG5ZRwFNo3V7859KQUofsz');
hoverSound.volume = 0.1;

document.querySelectorAll('.pendaftar-galaxy-scope .bg-white').forEach(card => {
    card.addEventListener('mouseenter', function() {
        // Uncomment to enable sound
        // hoverSound.currentTime = 0;
        // hoverSound.play().catch(() => {});
    });
});

// Performance optimization: Reduce animations on low-end devices
if (navigator.hardwareConcurrency && navigator.hardwareConcurrency < 4) {
    document.querySelectorAll('.aurora-layer').forEach(layer => {
        layer.style.display = 'none';
    });
}

console.log('🌌 Galaxy Dashboard Theme Loaded Successfully');
