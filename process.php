<?php
$data_file = 'data.json';

// Ambil data lama
$data = ["schedules" => [], "tasks" => []];
if (file_exists($data_file)) {
    $data = json_decode(file_get_contents($data_file), true);
}

// ------------ LOAD DATA ------------
if (isset($_GET['load'])) {
    echo json_encode($data);
    exit;
}

// ------------ TAMBAH JADWAL ------------
if (isset($_POST['add_jadwal'])) {
    $data['schedules'][] = [
        "mata_kuliah" => $_POST['mataKuliah'],
        "hari" => $_POST['hari'],
        "jam_mulai" => $_POST['jamMulai'],
        "jam_selesai" => $_POST['jamSelesai'],
        "ruangan" => $_POST['ruangan'],
        "dosen" => $_POST['dosen'],
        "sks" => $_POST['sks']
    ];
}

// ------------ HAPUS JADWAL ------------
if (isset($_POST['hapus_jadwal'])) {
    $idx = (int)$_POST['hapus_jadwal'];
    array_splice($data['schedules'], $idx, 1);
}

// ------------ TAMBAH TUGAS ------------
if (isset($_POST['add_tugas'])) {
    $data['tasks'][] = [
        "judul" => $_POST['tugas'],
        "deadline" => $_POST['deadline'],
        "status" => "Belum Selesai"
    ];
}

// ------------ UPDATE STATUS ------------
if (isset($_POST['selesai'])) {
    $data['tasks'][(int)$_POST['selesai']]['status'] = "Selesai";
}

if (isset($_POST['batalkan'])) {
    $data['tasks'][(int)$_POST['batalkan']]['status'] = "Belum Selesai";
}

// SIMPAN FILE JSON
file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT));

echo "OK";
exit;
