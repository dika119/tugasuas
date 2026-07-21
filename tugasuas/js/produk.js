// ===============================
// PILIH UKURAN
// ===============================

document.querySelectorAll(".ukuran").forEach(function(grup){

    const tombol = grup.querySelectorAll("span");

    tombol.forEach(function(item){

        item.addEventListener("click",function(){

            tombol.forEach(function(btn){
                btn.classList.remove("active");
            });

            this.classList.add("active");

        });

    });

});

// ===============================
// KERANJANG
// ===============================

let jumlahKeranjang = 0;

const badge = document.getElementById("cart-count");

document.querySelectorAll(".plus").forEach(function(btn){

    btn.addEventListener("click",function(){

        jumlahKeranjang++;

        if(badge){
            badge.innerHTML = jumlahKeranjang;
        }

        alert("Produk berhasil ditambahkan ke keranjang!");

    });

});