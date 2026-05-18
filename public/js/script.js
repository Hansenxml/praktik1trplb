alert("Kalkulator Sederhana")

function ambilNilai(){
    let a = parseFloat(document.getElementById("angka1").value);
    let b = parseFloat(document.getElementById("angka2").value);

    return {a,b};
}

function tambah(){
    let nilai = ambilNilai();
    let hasil = nilai.a + nilai.b;

    document.getElementById("hasil").innerHTML =
        "Hasil: " + hasil;
}

function kurang(){
    let nilai = ambilNilai();
    let hasil = nilai.a - nilai.b;

    document.getElementById("hasil").innerHTML =
        "Hasil: " + hasil;
}

function kali(){
    let nilai = ambilNilai();
    let hasil = nilai.a * nilai.b;

    document.getElementById("hasil").innerHTML =
        "Hasil: " + hasil;
}

function bagi(){
    let nilai = ambilNilai();
    let hasil = nilai.a / nilai.b;

    document.getElementById("hasil").innerHTML =
        "Hasil: " + hasil;
}