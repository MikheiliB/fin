document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".remove-btn").forEach(btn => {
        btn.addEventListener("click", () => {
            const prodId = btn.dataset.id;

            if (!confirm("ნამდვილად გსურთ პროდუქტის წაშლა?")) return;

            fetch("remove_product.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "prodId=" + prodId
            })
            .then(res => res.text())
            .then(response => {
                if (response === "OK") {
                    btn.closest(".product-card").remove();
                } else {
                    alert("შეცდომა მოხდა ❌");
                }
            });
        });
    });
});