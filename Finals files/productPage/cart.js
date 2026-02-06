document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".buy-btn").forEach(btn => {
        btn.addEventListener("click", () => {
            const productId = btn.dataset.id;

            fetch("add_to_cart.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "product_id=" + productId
            })
            .then(res => res.text())
            .then(data => {
                alert("პროდუქტი დაემატა კალათაში ✅");
            });
        });
    });
});


document.addEventListener("DOMContentLoaded", ()=>{
    document.querySelectorAll(".remove-btn").forEach(btn=> {
        btn.addEventListener("click", ()=> {
            const prodId = btn.dataset.id;

            fetch("remove_from_cart.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "prodId=" + prodId
            })
            .then(res => res.text())
            .then(() => {
                btn.closest(".product-card").remove();
            });
        });
    });
});