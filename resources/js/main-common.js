// Smooth animations and interactions
import { createClippedText } from './clipped-text-common.js';

/**
 * Menu contextuel garde uniquement.
 * Curseur : CSS natif (couleur site) — pas de DOM / rAF / Worker
 * (un Worker ne peut pas peindre le curseur OS/DOM).
 */
function initHomeVitrineContextMenu() {
    if (!document.body.classList.contains('home-vitrine')) {
        return;
    }

    const contextMenu = document.createElement('div');
    contextMenu.className = 'context-menu';
    contextMenu.innerHTML = `
    <div class="context-menu-item" data-action="home">
        <span>Accueil</span>
    </div>
    <div class="context-menu-separator"></div>
    <div class="context-menu-item" data-action="account">
        <span class="context-menu-account-label">Connexion · Inscription</span>
    </div>
    <div class="context-menu-item" data-action="realisations">
        <span>Réalisations</span>
    </div>
    <div class="context-menu-separator"></div>
    <div class="context-menu-item" data-action="contact">
        <span>CV</span>
    </div>
`;
    document.body.appendChild(contextMenu);

    document.addEventListener('contextmenu', (e) => {
        e.preventDefault();

        const labelEl = contextMenu.querySelector('.context-menu-account-label');
        if (labelEl) {
            const authed = document.body.dataset.brightshellAuthed === '1';
            const userName = document.body.dataset.brightshellUserName || '';
            labelEl.textContent = authed && userName
                ? userName
                : 'Connexion · Inscription';
        }

        const x = e.clientX;
        const y = e.clientY;
        contextMenu.style.left = `${x}px`;
        contextMenu.style.top = `${y}px`;
        contextMenu.classList.add('active');

        requestAnimationFrame(() => {
            const rect = contextMenu.getBoundingClientRect();
            if (rect.right > window.innerWidth) {
                contextMenu.style.left = `${x - rect.width}px`;
            }
            if (rect.bottom > window.innerHeight) {
                contextMenu.style.top = `${y - rect.height}px`;
            }
        });
    });

    document.addEventListener('click', (e) => {
        if (!contextMenu.contains(e.target)) {
            contextMenu.classList.remove('active');
        }
    });

    contextMenu.addEventListener('click', (e) => {
        const action = e.target.closest('.context-menu-item')?.dataset.action;
        if (!action) {
            return;
        }

        contextMenu.classList.remove('active');

        switch (action) {
            case 'home':
                window.location.href = document.body?.dataset?.brightshellHomeUrl || '/';
                break;
            case 'account': {
                const authed = document.body?.dataset.brightshellAuthed === '1';
                const loginUrl = document.body?.dataset.brightshellLoginUrl || '/login';
                const spaceUrl = document.body?.dataset.brightshellSpaceUrl || '/';
                window.location.href = authed ? spaceUrl : loginUrl;
                break;
            }
            case 'realisations':
                window.location.href = `${document.body?.dataset?.brightshellHomesiteUrl || '/homesite'}#realisations`;
                break;
            case 'contact':
                window.location.href = document.body?.dataset?.brightshellCvUrl || '/cv';
                break;
            default:
                break;
        }
    });
}

initHomeVitrineContextMenu();

// Smooth scroll for navigation links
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

// Add hover effect to brand image
const brandImage = document.querySelector('.brand-text-image');
if (brandImage) {
    brandImage.addEventListener('mouseenter', () => {
        brandImage.style.transform = 'scale(1.03)';
    });

    brandImage.addEventListener('mouseleave', () => {
        brandImage.style.transform = 'scale(1)';
    });
}

// Random star twinkling
function randomizeTwinkling() {
    const stars = document.querySelectorAll('.star');
    stars.forEach(star => {
        const randomDelay = Math.random() * 4;
        star.style.animationDelay = `${randomDelay}s`;
    });
}

randomizeTwinkling();

// Page load animation
window.addEventListener('load', () => {
    document.body.style.opacity = '0';
    setTimeout(() => {
        document.body.style.transition = 'opacity 1s ease-in-out';
        document.body.style.opacity = '1';
    }, 100);
});

// Fonction pour transformer un H1 en texte clippé
function transformH1ToClippedText(h1) {
    // Vérifier si ce H1 a déjà été transformé (pour éviter les doublons)
    if (h1.dataset.clipped === 'true') {
        return;
    }

    const text = h1.textContent.trim();
    if (!text) return;

    // Récupérer les styles du H1
    const computedStyle = window.getComputedStyle(h1);
    const fontSize = parseFloat(computedStyle.fontSize) || 200;
    const color = computedStyle.color || '#FFFFFF';

    // Créer le texte clippé avec les paramètres spécifiés
    const clippedSVG = createClippedText(text, {
        fontSize: fontSize,
        fontFamily: 'Gilroy ExtraBold',
        color: color,
        strokeWidth: 2.3,
        maxRepetitions: 21,
        startOffset: 0.5,
        maxOffset: 70,
        angle: 205,
        acceleration: 4.5
    });

    // Préserver les classes et l'ID du H1 original
    if (h1.id) clippedSVG.id = h1.id;
    if (h1.className) clippedSVG.className = h1.className;
    
    // Préserver les styles inline si présents
    if (h1.style.cssText) {
        clippedSVG.style.cssText = h1.style.cssText;
    }

    // Marquer comme transformé et remplacer
    h1.dataset.clipped = 'true';
    h1.parentNode.replaceChild(clippedSVG, h1);
}

// Fonction pour remplacer tous les H1 par du texte clippé
function replaceH1WithClippedText() {
    // Transformer tous les H1 existants SAUF ceux avec .realisations-title (géré par realisations.js)
    document.querySelectorAll('h1:not([data-clipped="true"]):not(.realisations-title)').forEach(h1 => {
        transformH1ToClippedText(h1);
    });
}

// Observer pour détecter les nouveaux H1 ajoutés dynamiquement
function setupH1Observer() {
    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            mutation.addedNodes.forEach((node) => {
                // Vérifier si le nœud ajouté est un H1
                if (node.nodeType === 1 && node.tagName === 'H1') {
                    transformH1ToClippedText(node);
                }
                // Vérifier aussi les H1 à l'intérieur du nœud ajouté SAUF .realisations-title
                if (node.nodeType === 1 && node.querySelectorAll) {
                    node.querySelectorAll('h1:not([data-clipped="true"]):not(.realisations-title)').forEach(h1 => {
                        transformH1ToClippedText(h1);
                    });
                }
            });
        });
    });

    // Observer les changements dans le body
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
}

// Remplacer l'image BRIGHTSHELL par le texte clippé
function replaceBrandNameWithClippedText() {
    console.log('replaceBrandNameWithClippedText appelée');

    const brandNameContainer = document.getElementById('brand-name-clipped');
    if (!brandNameContainer) {
        console.error('brand-name-clipped non trouvé');
        return;
    }

    console.log('Conteneur trouvé, création du texte clippé...');
    
    // S'assurer que le conteneur prend toute la largeur et centre verticalement
    brandNameContainer.style.display = 'flex';
    brandNameContainer.style.alignItems = 'center';
    brandNameContainer.style.justifyContent = 'center';
    brandNameContainer.style.width = '100%';

    // Récupérer les styles pour déterminer la taille
    // On va utiliser une taille responsive basée sur la largeur de l'écran
    const viewportWidth = window.innerWidth;
    // Taille beaucoup plus grande
    const fontSize = Math.max(Math.min(viewportWidth * 0.25, 400), 250); // Min 250px, max 400px, responsive

    console.log('FontSize calculé:', fontSize);

    try {
        // Créer le texte clippé BRIGHTSHELL
        const clippedSVG = createClippedText('BRIGHTSHELL', {
            fontSize: fontSize,
            fontFamily: 'Gilroy ExtraBold',
            color: '#e8f0f8', // Couleur du texte depuis CSS
            strokeWidth: 2.3,
            maxRepetitions: 21,
            startOffset: 0.5,
            maxOffset: 70,
            angle: 205,
            acceleration: 4.5
        });

        console.log('SVG créé:', clippedSVG);

        // Appliquer les styles pour que le SVG soit responsive et grand
        clippedSVG.style.width = '100%';
        clippedSVG.style.maxWidth = '1400px';
        clippedSVG.style.height = 'auto';
        clippedSVG.style.display = 'block';
        clippedSVG.style.margin = '0 auto';
        clippedSVG.style.transition = 'transform 0.35s ease';

        clippedSVG.addEventListener('mouseenter', () => {
            clippedSVG.style.transform = 'scale(1.02)';
        });

        clippedSVG.addEventListener('mouseleave', () => {
            clippedSVG.style.transform = 'scale(1)';
        });

        brandNameContainer.appendChild(clippedSVG);
        console.log('SVG ajouté au conteneur');
    } catch (error) {
        console.error('Erreur lors de la création du texte clippé:', error);
    }
}

// Attendre que la police soit chargée avant d'appliquer
window.addEventListener('load', () => {
    console.log('Page chargée, attente de la police...');
    
    // Configurer l'observer pour détecter automatiquement les nouveaux H1
    setupH1Observer();
    
    // Attendre que la police soit chargée
    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(() => {
            console.log('Police chargée, création du texte clippé...');
            setTimeout(() => {
                replaceH1WithClippedText(); // Transforme tous les H1 existants
                replaceBrandNameWithClippedText();
            }, 100);
        });
    } else {
        // Fallback si document.fonts n'est pas supporté
        setTimeout(() => {
            console.log('Fallback: création du texte clippé...');
            replaceH1WithClippedText(); // Transforme tous les H1 existants
            replaceBrandNameWithClippedText();
        }, 500);
    }
});