// LIVE SEARCH
const formCari = document.getElementById("form-search");
const inputCari = document.getElementById("cari");

if(formCari && inputCari){
    let timer;
    inputCari.addEventListener("keyup", function(){
        clearTimeout(timer);
        timer = setTimeout(function(){
            formCari.submit();
        },1000);
    });
}
console.log("script.js berhasil dimuat");


// CHART
const canvas = document.getElementById("chartKategori");
if(canvas){
    console.log("Canvas ditemukan");

    new Chart(canvas,{
        type:"bar",
        data:{
            labels:kategori,
            datasets:[{
                label:"Jumlah Produk",
                data:jumlah,
                backgroundColor:"#f8b6cf"
            }]
        }
    });
}

//TOGGLE
const menuToggle = document.getElementById("menu-toggle");
const sidebar = document.querySelector(".sidebar");

menuToggle.addEventListener("click", () => {
    sidebar.classList.toggle("active");
});
console.log("Toggle berhasil dibuat");

//DARK MODE
const darkBtn = document.getElementById("darkModeBtn");

if(localStorage.getItem("theme") === "dark"){
    document.body.classList.add("dark-mode");
}

darkBtn.addEventListener("click", function(){
    document.body.classList.toggle("dark-mode");
    if(document.body.classList.contains("dark-mode")){
        localStorage.setItem("theme","dark");
    }else{
        localStorage.setItem("theme","light");
    }
});
