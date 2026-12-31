<?php

function formatRupiah(float|int $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
