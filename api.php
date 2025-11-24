<?php
/**
 * Fungsi-fungsi untuk berinteraksi dengan API
 */

require_once 'config.php';

/**
 * Melakukan request ke API
 */
function apiRequest($url, $method = 'GET', $data = null, $isMultipart = false) {
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

    if ($data) {
        if ($isMultipart) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        } else {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        }
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        return ['code' => 0, 'response' => null, 'error' => $error];
    }

    return ['code' => $httpCode, 'response' => json_decode($response, true)];
}

/**
 * Mengambil semua data barang
 */
function getSemuaBarang() {
    $result = apiRequest(API_URL, 'GET');
    if ($result['code'] === 200 && isset($result['response']['data'])) {
        return $result['response']['data'];
    }
    return [];
}

/**
 * Mengambil detail barang berdasarkan ID
 */
function getBarangById($id) {
    $result = apiRequest(API_URL . '/' . $id, 'GET');
    if ($result['code'] === 200 && isset($result['response']['data'])) {
        return $result['response']['data'];
    }
    return null;
}

/**
 * Menambah barang baru
 */
function tambahBarang($data, $file = null) {
    $postData = [
        'nama_barang' => $data['nama_barang'],
        'harga' => $data['harga'],
        'stok' => $data['stok'],
        'deskripsi' => $data['deskripsi'],
        'kategori' => $data['kategori']
    ];

    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        $postData['gambar'] = new CURLFile($file['tmp_name'], $file['type'], $file['name']);
    }

    return apiRequest(API_URL, 'POST', $postData, true);
}

/**
 * Mengupdate barang
 */
function updateBarang($id, $data, $file = null) {
    $postData = [
        'nama_barang' => $data['nama_barang'],
        'harga' => $data['harga'],
        'stok' => $data['stok'],
        'deskripsi' => $data['deskripsi'],
        'kategori' => $data['kategori']
    ];

    // Jika ada file, gunakan POST dengan multipart
    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        $postData['gambar'] = new CURLFile($file['tmp_name'], $file['type'], $file['name']);
        return apiRequest(API_URL . '/' . $id, 'POST', $postData, true);
    }

    return apiRequest(API_URL . '/' . $id, 'PUT', $postData);
}

/**
 * Menghapus barang
 */
function hapusBarang($id) {
    return apiRequest(API_URL . '/' . $id, 'DELETE');
}
