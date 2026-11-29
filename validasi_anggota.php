<?php

function daftar_jenis_anggota() {
    return ["Mahasiswa", "Dosen", "Tenaga Kependidikan"];
}

function ambil_input_anggota($post) {
    $data = [
        "no_anggota"    => trim($post["no_anggota"] ?? ""),
        "nama_lengkap"  => trim($post["nama_lengkap"] ?? ""),
        "email"         => trim($post["email"] ?? ""),
        "no_hp"         => trim($post["no_hp"] ?? ""),
        "jenis_anggota" => trim($post["jenis_anggota"] ?? ""),
        "alamat"        => trim($post["alamat"] ?? "")
    ];

    return $data;
}

function validasi_data_anggota($data) {
    $errors = [];

    if (empty($data["no_anggota"])) {
        $errors[] = "Nomor anggota wajib diisi.";
    } elseif (!is_numeric($data["no_anggota"])) {
        $errors[] = "Nomor anggota harus berupa angka.";
    } elseif (strlen($data["no_anggota"]) > 15) {
        $errors[] = "Nomor anggota maksimal 15 digit.";
    }

    if (empty($data["nama_lengkap"])) {
        $errors[] = "Nama lengkap wajib diisi.";
    } elseif (strlen($data["nama_lengkap"]) > 100) {
        $errors[] = "Nama lengkap maksimal 100 karakter.";
    }

    if (empty($data["email"])) {
        $errors[] = "Email wajib diisi.";
    } elseif (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    } elseif (strlen($data["email"]) > 100) {
        $errors[] = "Email maksimal 100 karakter.";
    }

    if (empty($data["no_hp"])) {
        $errors[] = "Nomor HP wajib diisi.";
    } elseif (!is_numeric($data["no_hp"])) {
        $errors[] = "Nomor HP harus berupa angka.";
    } elseif (strlen($data["no_hp"]) < 10 || strlen($data["no_hp"]) > 13) {
        $errors[] = "Nomor HP harus 10 sampai 13 digit.";
    }

    if (!in_array($data["jenis_anggota"], daftar_jenis_anggota())) {
        $errors[] = "Pilih jenis anggota yang valid.";
    }

    if (empty($data["alamat"])) {
        $errors[] = "Alamat wajib diisi.";
    }

    return $errors;
}
