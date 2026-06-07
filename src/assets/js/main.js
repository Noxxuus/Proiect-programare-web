document.addEventListener("DOMContentLoaded", function () {
    
    // --- COD EXISTENT (Efecte vizuale carduri sau validare login) ---
    const cards = document.querySelectorAll(".card");
    cards.forEach((card, index) => {
        card.style.opacity = "0";
        card.style.transition = "opacity 0.5s ease-in-out";
        setTimeout(() => { card.style.opacity = "1"; }, index * 100);
    });


    // --- IMPLEMENTARE BUTOANE SOCIAL MEDIA ---

    document.addEventListener("click", function (e) {
        
        // 1. LOGICĂ BUTON INIMIOARĂ (LIKE)
        const likeBtn = e.target.closest(".btn-like");
        if (likeBtn) {
            // Schimbăm clasele Bootstrap: dacă e gri (text-secondary) devine roșu (text-danger) și invers
            if (likeBtn.classList.contains("text-secondary")) {
                likeBtn.classList.remove("text-secondary");
                likeBtn.classList.add("text-danger");
                
                // Opțional: Poți salva starea local în browser ca să rămână roșie la refresh
                localStorage.setItem("liked_post_" + likeBtn.dataset.id, "true");
            } else {
                likeBtn.classList.remove("text-danger");
                likeBtn.classList.add("text-secondary");
                
                localStorage.removeItem("liked_post_" + likeBtn.dataset.id);
            }
        }

        // 2. LOGICĂ BUTON SHARE (COPIERE LINK DIRECT)
        const shareBtn = e.target.closest(".btn-share");
        if (shareBtn) {
            const postId = shareBtn.getAttribute("data-id");
            
            // Generăm dinamic link-ul absolut către view.php indiferent dacă ești pe localhost sau live server
            const postUrl = `${window.location.origin}${window.location.pathname.replace('index.php', '')}view.php?id=${postId}`;
            
            // Folosim API-ul nativ Clipboard pentru copiere asincronă
            navigator.clipboard.writeText(postUrl).then(() => {
                // Oferim feedback vizual utilizatorului schimbând temporar textul butonului
                const originalContent = shareBtn.innerHTML;
                
                shareBtn.innerHTML = "✓ Copiat!";
                shareBtn.classList.remove("btn-outline-primary");
                shareBtn.classList.add("btn-success");
                
                // Revenim la starea inițială după 2 secunde
                setTimeout(() => {
                    shareBtn.innerHTML = originalContent;
                    shareBtn.classList.remove("btn-success");
                    shareBtn.classList.add("btn-outline-primary");
                }, 2000);
                
            }).catch(err => {
                console.error("Eroare la copierea link-ului: ", err);
                alert("Nu s-a putut copia link-ul automat.");
            });
        }
    });

    // PĂSTRARE STARE INIMIOARE DUPĂ REFRESH
    // Verificăm ce postări au primit like anterior și le facem roșii din start
    document.querySelectorAll(".btn-like").forEach(btn => {
        const postId = btn.getAttribute("data-id");
        if (localStorage.getItem("liked_post_" + postId) === "true") {
            btn.classList.remove("text-secondary");
            btn.classList.add("text-danger");
        }
    });
});