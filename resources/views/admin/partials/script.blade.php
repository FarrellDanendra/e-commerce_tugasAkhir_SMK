<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/jquery-migrate-3.0.1.min.js') }}"></script>
<script src="{{ asset('js/popper.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/jquery.easing.1.3.js') }}"></script>
<script src="{{ asset('js/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('js/jquery.stellar.min.js') }}"></script>
<script src="{{ asset('js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('js/jquery.animateNumber.min.js') }}"></script>
<script src="{{ asset('js/scrollax.min.js') }}"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
<script src="{{ asset('js/google-map.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.js-truncate').forEach(el => {
            let maxLength = 30; // Batasi jumlah karakter
            let text = el.textContent.trim();
            if (text.length > maxLength) {
                el.textContent = text.substring(0, maxLength) + "...";
            }
        });
    });

    function searchProduct() {
        let query = document.getElementById("search-box").value.toLowerCase();
        let products = document.querySelectorAll(".product");

        products.forEach(product => {
            let name = product.querySelector("h2").textContent.toLowerCase();
            if (name.includes(query)) {
                product.parentElement.style.display = "block";
            } else {
                product.parentElement.style.display = "none";
            }
        });
    }

    // document.addEventListener("DOMContentLoaded", function() {
    //     const proofImage = document.querySelector("img[alt='Bukti Pembayaran']");
    //     const modal = document.getElementById("imageModal");
    //     const modalImage = document.getElementById("modalImage");

    //     proofImage.addEventListener("click", function() {
    //         modalImage.src = proofImage.src;
    //         modal.classList.remove("hidden");
    //     });

    //     modal.addEventListener("click", function() {
    //         modal.classList.add("hidden");
    //     });
    // });
</script>
