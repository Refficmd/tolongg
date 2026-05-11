<?php
// app/Helpers/QueryHelper.php

class QueryHelper {

    public static function filters(): array {
        return [
            'provinsi'    => trim($_GET['provinsi']    ?? ''),
            'kab_kota'         => trim($_GET['kab_kota']         ?? ''),
            'kelas'       => trim($_GET['kelas']       ?? ''),
            'jenis'       => trim($_GET['jenis']       ?? ''),
            'kepemilikan' => trim($_GET['kepemilikan'] ?? ''),
            'status_blu'  => trim($_GET['status_blu']  ?? ''),
            'search'      => trim($_GET['search']      ?? ''),
        ];
    }

public static function buildWhere(array $f): array {

    $f = array_merge([
        'provinsi'    => '',
        'kab_kota'    => '',
        'kelas'       => '',
        'jenis'       => '',
        'kepemilikan' => '',
        'status_blu'  => '',
        'search'      => '',
    ], $f);

    $conds = [];
    $params = [];

    if ($f['provinsi']) {
        $conds[] = "provinsi = :provinsi";
        $params[':provinsi'] = $f['provinsi'];
    }

    if ($f['kab_kota']) {
        $conds[] = "kab_kota = :kab_kota";
        $params[':kab_kota'] = $f['kab_kota'];
    }

    if ($f['kelas']) {
        $conds[] = "kelas = :kelas";
        $params[':kelas'] = $f['kelas'];
    }

    if ($f['jenis']) {
        $conds[] = "jenis = :jenis";
        $params[':jenis'] = $f['jenis'];
    }

    if ($f['kepemilikan']) {
        $conds[] = "kepemilikan = :kepemilikan";
        $params[':kepemilikan'] = $f['kepemilikan'];
    }

    if ($f['status_blu']) {
        $conds[] = "status_blu = :status_blu";
        $params[':status_blu'] = $f['status_blu'];
    }

    if ($f['search']) {
        $conds[] = "(nama LIKE :s1 OR kab_kota LIKE :s2 OR provinsi LIKE :s3)";
        $params[':s1'] = '%'.$f['search'].'%';
        $params[':s2'] = '%'.$f['search'].'%';
        $params[':s3'] = '%'.$f['search'].'%';
    }

    return [
        'where'  => $conds ? 'WHERE '.implode(' AND ', $conds) : '',
        'params' => $params,
    ];
}

    public static function one(PDO $db, string $sql, array $params = []): ?array {
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() ?: null;
    }

    public static function all(PDO $db, string $sql, array $params = []): array {
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function scalar(PDO $db, string $sql, array $params = []): mixed {
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    public static function column(PDO $db, string $sql): array {
        return $db->query($sql)->fetchAll(PDO::FETCH_COLUMN);
    }
}