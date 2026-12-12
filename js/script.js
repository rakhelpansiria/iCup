// fitur pencarian jenis cupang

var kolomCari = document.getElementById("cari");
var semuaKartu = document.getElementsByClassName("kartu");
var pesan = document.getElementById("pesan");

function cariJenis(){
    var kata = kolomCari.value.toLowerCase();
    var jumlah = 0;

    // cek satu-satu kartunya
    for(var i = 0; i < semuaKartu.length; i++){
        var isiKartu = semuaKartu[i].innerText.toLowerCase();

        if(isiKartu.includes(kata)){
            semuaKartu[i].style.display = "block";
            jumlah++;
        }else{
            semuaKartu[i].style.display = "none";
        }
    }

    // kalau gak ada yang cocok, munculin pesan
    if(jumlah == 0){
        pesan.style.display = "block";
    }else{
        pesan.style.display = "none";
    }
}

// jalan tiap kali ngetik
kolomCari.addEventListener("keyup", cariJenis);