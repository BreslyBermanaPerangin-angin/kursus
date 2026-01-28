<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pembayaran extends Model
{
    use HasFactory;
    protected $table = "pembayaran";
    protected $fillable = ["id_pembayaran","bukti_pembayaran","status","verifikasi","tgl_pembayaran","total_bayar","jatuh_tempo","id_pendaftaran"];
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey= "id";

	public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class, 'id_pendaftaran');
 	}
    public static function id()
    {
    	$data = DB::table('pembayaran')->orderby('id_pendaftaran','DESC')->first();
            if (!$data) {
                return 'TAG' . now()->format('y') . '001';
            }
            $kodeakhir5 = substr($data->id_pendaftaran, -3);
            $kodeku = (int) $kodeakhir5;
            $addNol = '';
            $kodetb = 'TAG';
            $kode = (int) $kodeku + 1;
            $incrementKode = $kode;

            if (strlen((string) $kode) == 1) {
                $addNol = "000";
            } elseif (strlen((string) $kode) == 2) {
                $addNol = "00";
            } elseif (strlen((string) $kode) == 3) {
                $addNol = "0";
            } elseif (strlen((string) $kode) >= 4) {
                $addNol = "";
            }
            $kodeBaru = $kodetb . now()->format('y') . $addNol . $incrementKode;
            return $kodeBaru;
    }
}
