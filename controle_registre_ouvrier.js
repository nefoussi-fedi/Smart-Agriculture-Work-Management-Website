const form = document.getElementById('registerForm');
const errorDiv = document.getElementById('error');

form.addEventListener('submit', function(e) {
    // Empêche l'envoi pour faire les tests
    e.preventDefault(); 

    // Récupération des données
    const nom = document.getElementById('nom').value.trim();
    const prenom = document.getElementById('prenom').value.trim();
    const email = document.getElementById('email').value.trim();
    const cin = document.getElementById('cin').value.trim();
    const photo = document.getElementById('photo').files[0];
    const password = document.getElementById('password').value;

    // Expressions régulières
    const lettersRegex = /^[A-Za-zÀ-ÖØ-öø-ÿ\s'-]+$/;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    let message = "";

    // Tests de contrôle
    if (!lettersRegex.test(nom)) {
        message = "Le nom doit contenir uniquement des lettres.";
    } else if (!lettersRegex.test(prenom)) {
        message = "Le prénom doit contenir uniquement des lettres.";
    } else if (!emailRegex.test(email)) {
        message = "Format d'email invalide.";
    } else if (cin.length !== 8 || isNaN(cin)) {
        message = "Le CIN doit contenir exactement 8 chiffres.";
    } else if (!photo) {
        message = "La photo de profil est obligatoire.";
    } else if (password.length < 6) {
        message = "Le mot de passe doit faire au moins 6 caractères.";
    }

    if (message !== "") {
        errorDiv.textContent = message;
        errorDiv.style.display = 'block';
        window.scrollTo(0, 0); 
    } else {
        errorDiv.style.display = 'none';
        form.submit(); 
    }
});