<?php

namespace App\Helpers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use OwenIt\Auditing\Models\Audit;

use Carbon\Carbon;
use Session;
use Auth;
use DB;
use Route;
use Crypt;
use DateTime;

use JWTAuth;
use Exception;
use Str;


class Helpers {

    public static function setApp(){
    }


    public static function hasPermission($views, $isAllRequired = false){

    	if(!Auth::check()){
    		return redirect('/auth');
    	}
    	$idu = Auth::user()->id;

		$priviledge = Auth::user()->priviledge;
		if (!empty($priviledge) && !is_null($priviledge)) { //kalo ada priviledges ada
			$prv = json_decode($priviledge);

			if (is_array($views)) {
				
				$isGranted = true;
				$allownesAccess = 0;
				foreach ($views as $item) {

					$has = false;
					$allownes = 0;
					$isAllPermissionRequired = Str::contains($item, '*');
					$item = $isAllPermissionRequired ? Str::replace("*", "", $item) : $item;
					$expViews = Str::of($item)->explode(':');
					$view = isset($expViews[0]) ? $expViews[0] : '';
					$expRawAction = Str::of((isset($expViews[1]) ? $expViews[1] : ''))->explode(',')->all();
					
					if(isset($prv->{$view})){
						if(is_array($prv->{$view})){
							if(is_array($expRawAction)){
								foreach($expRawAction as $act){
									if (in_array($act, $prv->{$view})) {
										$allownes++;
									}
								}
								$has = $isAllPermissionRequired ? ($allownes == count($expRawAction)) : ($allownes > 0);
							} else {
								$has = in_array($prv->{$view}, $expRawAction);
							}
						}
					}

					if($has){
						$allownesAccess++;
					}
				}

    			return $isAllRequired ? ($allownesAccess == count($views)) : ($allownesAccess > 0);

    		} else {
				$isGranted = false;
				$allownes = 0;
				$isAllPermissionRequired = Str::contains($views, '*');
				$views = $isAllPermissionRequired ? Str::replace("*", "", $views) : $views;
				$expViews = Str::of($views)->explode(':');
				$view = isset($expViews[0]) ? $expViews[0] : '';
				$expRawAction = Str::of((isset($expViews[1]) ? $expViews[1] : ''))->explode(',')->all();
				
				if(isset($prv->{$view})){
					if(is_array($prv->{$view})){
						if(is_array($expRawAction)){
							foreach($expRawAction as $act){
								if (in_array($act, $prv->{$view})) {
									$allownes++;
								}
							}
							$isGranted = $isAllPermissionRequired ? ($allownes == count($expRawAction)) : ($allownes > 0);
						} else {
							$isGranted = in_array($prv->{$view}, $expRawAction);
						}
					}
				}
				
    			return $isGranted;
    		}

    	} else { //kalo rolenya gada
    		return false;
    	}
    }


	public static function set_active($uri, $output = 'active') {
		if( is_array($uri) ) {
			foreach ($uri as $u) {
				if (Route::is($u)) {
					return $output;
				}
			}
		} else {
			if (Route::is($uri)){
				return $output;
					}
		}
	}


	public static function encx($data){
		$output = base64_encode($data);
	    $outputx = strtr(
	                $output,
	                array(
	                    '+' => '.',
	                    '=' => '-',
	                    '/' => '~'
	                )
	            );

		return $outputx;
	}

	public static function decx($data){
		$string = strtr(
			$data,
			array(
				'.' => '+',
				'-' => '=',
				'~' => '/'
			)
		);
		$output = base64_decode($string);

		return $output;
	}


	public static function encodex( $string, $key="", $url_safe=TRUE) {
	    // you may change these values to your own
	    $secret_key = 'my_simple_secret_key';
	    $secret_iv = 'my_simple_secret_iv';

	    $output = false;
	    $encrypt_method = "AES-256-CBC";
	    $key = hash( 'sha256', $secret_key );
	    $iv = substr( hash( 'sha256', $secret_iv ), 0, 16 );

	    $output = base64_encode( openssl_encrypt( $string, $encrypt_method, $key, 0, $iv ) );

	    if ($url_safe)
	    {
	        $output = strtr(
	                $output,
	                array(
	                    '+' => '.',
	                    '=' => '-',
	                    '/' => '~'
	                )
	            );
	    }

	    return $output;
	}

	public static function decodex( $string, $key="", $url_safe=TRUE) {
	    // you may change these values to your own
	    $secret_key = 'my_simple_secret_key';
	    $secret_iv = 'my_simple_secret_iv';

	    $output = false;
	    $encrypt_method = "AES-256-CBC";
	    $key = hash( 'sha256', $secret_key );
	    $iv = substr( hash( 'sha256', $secret_iv ), 0, 16 );
	    $string = strtr(
	            $string,
	            array(
	                '.' => '+',
	                '-' => '=',
	                '~' => '/'
	            )
	        );
	    $output = openssl_decrypt( base64_decode( $string ), $encrypt_method, $key, 0, $iv );

	    return $output;
	}
 

	public static function diffTanggal($days, $tgl){
		$tgl = strtotime($tgl);
		$date = strtotime($days." day", $tgl);
		$tanggalnew = date('Y-m-d', $date);

		return $tanggalnew;
	}

	public static function cekUmur($a){
	    $tanggal = new DateTime($a);
	    $today = new DateTime('today');
	    $y = $today->diff($tanggal)->y;

	    return $y;
	}

	public static function cekNilai($a){
		//dd(Hash::make('guekuncen###'));
	    $nilai = trim($a);
	    if (is_numeric($nilai) && $nilai > 0 && $nilai < 6) {
	        return true;
	    }else{
	        return false;
	    }
	}

	public static function batasi($a, $b){
	    if(strlen($a) <= $b){
	        return $a;
	    }else{
	        return substr($a, 0, $b).'[...]';
	    }
	}

	public static function cekTanggal($selisih, $tglAwal){
		$hari = ($selisih < 1 ? $selisih : "+".$selisih);
		$hitung = date('Y-m-d', strtotime($hari." day", strtotime($tglAwal)));
		return $hitung;
	}

	public static function tglWaktu($tanggal){

		$pecah1=explode(" ", $tanggal);
		$tgl = self::tanggal($pecah1[0]);
		if (isset($pecah1[1])){
			$waktu = date('H:i:s', strtotime($pecah1[1]));
		} else {
			$waktu = "";
		}
		return $tgl.' '.$waktu;
	}

	public static function tglWaktu1($tanggal){

		$pecah1=explode(" ", $tanggal);
		$tgl = self::tanggal1($pecah1[0]);
		if (isset($pecah1[1])){
			$waktu = date('H:i:s', strtotime($pecah1[1]));
		} else {
			$waktu = "";
		}
		return $tgl.' '.$waktu;
	}

	public static function tanggal($tgl){

		$tanggal = substr($tgl,8,2);
		$bulan   = self::getBulan(substr($tgl,5,2));
		$tahun   = substr($tgl,0,4);
		return $tanggal.' '.$bulan.' '.$tahun;
	}

	public static function tanggal1($tgl){

		$tanggal = substr($tgl,8,2);
		$bulan   = self::getBulan1(substr($tgl,5,2));
		$tahun   = substr($tgl,0,4);
		return $tanggal.' '.$bulan.' '.$tahun;
	}

	public static function tglWaktuHari($tgl){

		$dayList = array(
			'Sun' => 'Minggu',
			'Mon' => 'Senin',
			'Tue' => 'Selasa',
			'Wed' => 'Rabu',
			'Thu' => 'Kamis',
			'Fri' => 'Jumat',
			'Sat' => 'Sabtu'
		);

		$pecah1=explode(" ", $tgl);
		$tgl = self::tanggal($pecah1[0]);

		$idxday = date('D', strtotime($pecah1[0]));

		$hari = $dayList[$idxday] ? $dayList[$idxday].', ' : '';

		if (isset($pecah1[1])){
			$waktu = date('H:i:s', strtotime($pecah1[1]));
		} else {
			$waktu = "";
		}

		return $hari.$tgl.' '.$waktu;
	}

	public static function getBulan($bln){
		switch ($bln){
		case 1:
		return "Januari";
		break;
		case 2:
		return "Februari";
		break;
		case 3:
		return "Maret";
		break;
		case 4:
		return "April";
		break;
		case 5:
		return "Mei";
		break;
		case 6:
		return "Juni";
		break;
		case 7:
		return "Juli";
		break;
		case 8:
		return "Agustus";
		break;
		case 9:
		return "September";
		break;
		case 10:
		return "Oktober";
		break;
		case 11:
		return "November";
		break;
		case 12:
		return "Desember";
		break;
		}
	}

	public static function getBulan1($bln){
		switch ($bln){
		case 1:
		return "Jan";
		break;
		case 2:
		return "Feb";
		break;
		case 3:
		return "Mar";
		break;
		case 4:
		return "Apr";
		break;
		case 5:
		return "Mei";
		break;
		case 6:
		return "Jun";
		break;
		case 7:
		return "Jul";
		break;
		case 8:
		return "Ags";
		break;
		case 9:
		return "Sep";
		break;
		case 10:
		return "Okt";
		break;
		case 11:
		return "Nov";
		break;
		case 12:
		return "Des";
		break;
		}
	}


	public static function getRomawi($bln){
        switch ($bln){
        case 1:
            return "I";
        break;
        case 2:
            return "II";
        break;
        case 3:
            return "III";
        break;
        case 4:
            return "IV";
        break;
        case 5:
            return "V";
        break;
        case 6:
            return "VI";
        break;
        case 7:
            return "VII";
        break;
        case 8:
            return "VIII";
        break;
        case 9:
            return "IX";
        break;
        case 10:
            return "X";
        break;
        case 11:
            return "XI";
        break;
        case 12:
            return "XII";
        break;
        }
	}

	public static function duration($timestamp){
			$selisih = time() - strtotime($timestamp) ;
			$detik = $selisih ;
			$menit = round($selisih / 60 );
			$jam = round($selisih / 3600 );
			$hari = round($selisih / 86400 );
			$minggu = round($selisih / 604800 );
			$bulan = round($selisih / 2419200 );
			$tahun = round($selisih / 29030400 );
			if ($detik <= 60) {
				$waktu = $detik.' second ago';
			} else if ($menit <= 60) {
				$waktu = $menit.' minute ago';
			} else if ($jam <= 24) {
				$waktu = $jam.' hours ago';
			} else if ($hari <= 7) {
				$waktu = $hari.' days ago';
			} else if ($minggu <= 4) {
				$waktu = $minggu.' weeks ago';
			} else if ($bulan <= 12) {
				$waktu = $bulan.' months ago';
			} else {
				$waktu = $tahun.' years ago';
			}
			return $waktu;
	}


	public static function numberFormat($angka){
		return number_format($angka, 0, ',', '.');
	}

	public static function numberFormat1($angka){
		return number_format($angka, 0, '.', ',');
	}

	public static function generateKey($length){
		return substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz'),1,$length);
	}

	public static function generateUniqueID($limit){
		return substr(base_convert(sha1(uniqid(mt_rand())), 16, 36), 0, $limit);
	}

	public static function generateUniqueID1($limit){
		return substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$limit);
	}

	public static function getLastHariKerja($date){
		$currentWeekDay = date("w", strtotime($date));

		switch ($currentWeekDay) {
			case "1": {  // monday
				$lastWorkingDay = date("Y-m-d", strtotime("-3 day", strtotime($date)));
				break;
			}
			case "0": {  // sunday
				$lastWorkingDay = date("Y-m-d", strtotime("-2 day", strtotime($date)));
				break;
			}
			default: {  //all other days
				$lastWorkingDay = date("Y-m-d", strtotime("-1 day", strtotime($date)));
				break;
			}
		}

		return $lastWorkingDay;
	}

	public static function dxData1($qry, $request, $eager, $excludeSearch = [], $defOrderBy = [], $totsummary = null){

		// $defOrderBy = is_null($defOrderBy) ? ['id' => 'desc'] : $defOrderBy;
        $search = isset($request->filter) ? json_decode($request->filter) : '';
        $limit = isset($request->take) ? $request->take : 10;
        $offset = isset($request->skip) ? $request->skip : 0;
        $group = isset($request->group) ? json_decode($request->group) : [];

		$datax = [];

		if(!empty($group)){

			$count = $qry->count();

			$raw = "CONCAT(";

			foreach($group as $colx){
				$column = $colx->selector;
				if(isset($excludeSearch[$column])){
					if($excludeSearch[$column] != 'X'){
						$exp = explode('/', $excludeSearch[$column]);
						$no = 0;
						foreach($exp as $coll){
							$no++;
							if($no > 1){
								$raw .= "' - ',".$coll;
							} else {
								$raw .= $coll.',';
							}
						} 
					}
				}
			}

			$raw .= ") AS groupKey, ";

			$raw .= "COUNT(*) AS xtdata";

			$qry->select(DB::raw($raw));


			if(!empty($search)) {

				$filters = $search;
				if(in_array('and', $filters)) {

					$filters = ($filters);

					if( !empty($filters) ) {
						$qry->where(function($qry) use ($filters, $eager, $excludeSearch){
							foreach($filters as $filter) {
								if(is_array($filter)) {

									if(in_array('or', $filter)){

										$qry->where(function($query) use ($filter, $eager, $excludeSearch){
											$i = 0;

											foreach($filter as $filter1) {
												if(is_array($filter1)) {
													if ($i == 0){
														Self::doFilter($filter1, $query, $eager, $excludeSearch);
													} else {
														Self::doFilterOr($filter1, $query, $eager, $excludeSearch);
													}
						
													$i++;
												}
											}
			
										});
					
									} else {

										$column = $filter[0];
										$rawx = 'CONCAT(';
										if(isset($excludeSearch[$column])){
											if($excludeSearch[$column] != 'X'){
												$exp = explode('/', $excludeSearch[$column]);
												$no = 0;
												foreach($exp as $coll){
													$no++;
													if($no > 1){
														$rawx .= "' - ',".$coll;
													} else {
														$rawx .= $coll.',';
													}
												} 

												$qry->whereRaw($rawx.") = '".$filter[2]."'");
											}
										}
										
									}
								}
							}

						});
					}

				} else {

					$column = $filters[0];
					$rawx = 'CONCAT(';
					if(isset($excludeSearch[$column])){
						if($excludeSearch[$column] != 'X'){
							$exp = explode('/', $excludeSearch[$column]);
							$no = 0;
							foreach($exp as $coll){
								$no++;
								if($no > 1){
									$rawx .= "' - ',".$coll;
								} else {
									$rawx .= $coll.',';
								}
							}

							$qry->whereRaw($rawx.") = '".$filters[2]."'");
						}
					}

				}
			}

			foreach($group as $item){

				$column = $item->selector;
				$colorder = $item->desc ? "desc" : "asc";

				if(isset($excludeSearch[$column])){
					if($excludeSearch[$column] != 'X'){
						$exp = explode('/', $excludeSearch[$column]);
						foreach($exp as $col){
							$qry->groupBy($col);
						}
						$qry->groupBy($exp[0])->orderBy($exp[0], $colorder);
					}
				}
			}


			if(isset($request->take)){
				$data = $qry->take($limit)->skip($offset)->get();
			} else {
				$data = $qry->get();
			}
			
			$gcount = $data->count();

			$datax = ['data' => $data, 'groupCount' => $gcount, 'totalCount' => $count, 'grouped' => true];


		} else {
			


			if(!empty($search)) {
				$qry = Self::dxDataGridFilters($search, $qry, $eager, $excludeSearch);
			}
	
			$count = $qry->count();
			
	
			if(isset($request->orderby)) {
				$ord = explode(" ", $request->orderby);
				if (isset($ord[1])){
					if(isset($excludeSearch[$ord[0]])){
						$expord = explode('/', $excludeSearch[$ord[0]]);
						foreach($expord as $key => $val){
							$qry->orderBy($val, $ord[1]);
						}
					} else {
						$qry->orderBy($ord[0], $ord[1]);
					}
				} else {
					if(isset($excludeSearch[$request->orderby])){
						$expord = explode('/', $excludeSearch[$request->orderby]);
						foreach($expord as $key => $val){
							$qry->orderBy($val, $request->orderby_method);
						}
					} else {
						$qry->orderBy($request->orderby, $request->orderby_method);
					}
	
				}
	
				if(!is_null($defOrderBy)){
					foreach($defOrderBy as $key => $val){
						if(isset($ord[1])){
							if ($key != $ord[0]){
								$qry->orderBy($key, $val);
							}
						} else {
							if ($key != $request->orderby){
								$qry->orderBy($key, $val);
							}
						}
					} 	
				}
	
			} else { 
				if(!is_null($defOrderBy)){
					foreach($defOrderBy as $key => $val){
						$qry->orderBy($key, $val);
					}	
				}
			}
	
	
			$summ = array();
			if($totsummary != null){
				foreach($totsummary as $itemsum){
					$summ[$itemsum] = $qry->get()->sum($itemsum);
				}
			}
	
			/* if(!empty($groupByRaw)){
				$qry->groupByRaw($groupByRaw);
			} */
	
			
			if(isset($request->take)){
				$data = $qry->take($limit)->skip($offset)->get();
			} else {
				$data = $qry->get();
			}



			//dd($data);
			$datax = ['data' => $data, 'summary' => $summ, 'totalCount' => $count];

	
		}

		return $datax;
	}

	// ============================= DX WEB INTERPRETER ====================================

	public static function dxData($qry, $request, $eager, $excludeSearch = [], $defOrderBy = [], $totsummary = null){

		// $defOrderBy = is_null($defOrderBy) ? ['id' => 'desc'] : $defOrderBy;
        $search = isset($request->filter) ? json_decode($request->filter) : '';
        $limit =  isset($request->take) ? $request->take : 10;
        $offset = isset($request->skip) ? $request->skip : 0;
        $group = isset($request->group) ? json_decode($request->group) : [];
		$orderby = isset($request->orderby) ? json_decode($request->orderby) : null;



		$datax = [];
 


		if(!empty($search)) {
			$qry = Self::dxDataGridFilters($search, $qry, $eager, $excludeSearch);
		}

		$count = $qry->count();
		

		if($orderby) {
			if(is_array($orderby)){
				foreach ($orderby as $key => $item) {
					$selector = $item->selector;
					$orderby_method = $item->desc ? 'desc' : 'asc';

					if(isset($excludeSearch[$selector])){
						$expord = explode('/', $excludeSearch[$selector]);
						foreach($expord as $key => $val){
							$qry->orderBy($val, $orderby_method);
						}
					} else {
						$qry->orderBy($selector, $orderby_method);
					}
				}
			}
			

			if(!is_null($defOrderBy)){
				foreach($defOrderBy as $key => $val){
					if (collect($orderby)->where('selector', $key)->count() < 1){
						$qry->orderBy($key, $val);
					}
				} 	
			}
			

		} else { 
			if(!is_null($defOrderBy)){
				foreach($defOrderBy as $key => $val){
					$qry->orderBy($key, $val);
				}	
			}
		}

		// dd($qry->dd());
		
		$summ = array();
		if($totsummary != null){
			foreach($totsummary as $itemsum){
				$summ[$itemsum] = $qry->get()->sum($itemsum);
			}
		}


		
		if(isset($request->take)){
			$data = $qry->take($limit)->skip($offset)->get();
		} else {
			$data = $qry->get();
		}



		$datax = ['data' => $data, 'summary' => $summ, 'totalCount' => $count];



		return $datax;
	}

	public static function dxDataGridFilters($filters, $query, $eager, $excludeSearch)
    {


        if(in_array('and',$filters)) {

            $filters = ($filters);

            if( !empty($filters) ) {
				$query->where(function($qry) use ($filters, $eager, $excludeSearch){
					foreach($filters as $filter) {
						if(is_array($filter)) {
							Self::dxDataGridFilters($filter, $qry, $eager, $excludeSearch);
						}
					}

				});
            }

        } else if(in_array('or',$filters)) {

            $filters = ($filters);

            if( !empty($filters) ) {
				$query->where(function($query) use ($filters, $eager, $excludeSearch){

					$i = 0;
					foreach($filters as $filter) {
						if(is_array($filter)) {
							if ($i == 0){
								Self::doFilter($filter, $query, $eager, $excludeSearch);
							} else {
								Self::doFilterOr($filter, $query, $eager, $excludeSearch);
							}

							$i++;
						}
					}
				});
            }
        } else {

			if(count($filters) == count($filters, COUNT_RECURSIVE)){
				Self::doFilter($filters, $query, $eager, $excludeSearch);
			} else {
				if(in_array('and',$filters) || in_array('or',$filters)) {
					Self::dxDataGridFilters($filters, $query, $eager, $excludeSearch);
				} else {
					foreach($filters as $filter) {
						if(is_array($filter)) {
							Self::dxDataGridFilters($filter, $query, $eager, $excludeSearch);
						}
					}
				}
			}
		}
		
		return $query;

    }

    private static function doFilter($filter, $query, $eager, $excludeSearch)
    {

		if(isset($excludeSearch[$filter[0]])){


			if($excludeSearch[$filter[0]] != 'X'){

				if (isset($eager[$filter[0]])) {

					$expx = explode('/', $eager[$filter[0]]);
					$trans = Self::dxTranslateFilter($filter);
					$query->whereHas($expx[0], function($q) use ($expx, $filter, $trans){
						$q->where($expx[1], $trans[0],  $trans[1]);
					});
	
	
				} else {
					$expxc = explode('/', $excludeSearch[$filter[0]]);
					$query->where(function($q) use ($filter, $excludeSearch, $expxc){
						foreach($expxc as $key => $row){
							$trans = Self::dxTranslateFilter($filter);
							if($key == 0){
								$q->where($row, $trans[0], $trans[1]);
							} else {
								$q->orWhere($row, $trans[0], $trans[1]);
							}
						}
					});
		
				}
	
			}

		
		} else {
 

			if (count($eager) < 1){


				$trans = Self::dxTranslateFilter($filter);
				$query->where($filter[0], $trans[0],  $trans[1]);

	
			} else {
	
	
				if (isset($eager[$filter[0]])) {
	
					//kalo pake eager loading
					$expx = explode('/', $eager[$filter[0]]);

					$trans = Self::dxTranslateFilter($filter);

					$query->whereHas($expx[0], function($q) use ($expx, $filter, $trans){
						$q->where($expx[1], $trans[0],  $trans[1]);
					});


				} else {
	
					$trans = Self::dxTranslateFilter($filter);
					$query->where($filter[0], $trans[0],  $trans[1]);

				}
	
	
			}
	
		}
 
		return $query;


    }

    private static function doFilterOr($filter, $query, $eager, $excludeSearch)
    {

		
		if(isset($excludeSearch[$filter[0]])){
	

			if($excludeSearch[$filter[0]] != 'X'){

				if (isset($eager[$filter[0]])) {

					$expx = explode('/', $eager[$filter[0]]);
					$trans = Self::dxTranslateFilter($filter);
					$query->orWhereHas($expx[0], function($q) use ($expx, $filter, $trans){
						$q->where($expx[1], $trans[0],  $trans[1]);
					});


				} else {
					$expxc = explode('/', $excludeSearch[$filter[0]]);
					$query->orWhere(function($q) use ($filter, $excludeSearch, $expxc){
						foreach($expxc as $key => $row){
							$trans = Self::dxTranslateFilter($filter);
							if($key == 0){
								$q->where($row, $trans[0], $trans[1]);
							} else {
								$q->orWhere($row, $trans[0], $trans[1]);
							}
						}
					});
		
				}

			}

		
		} else {
			
			if (count($eager) < 1){

				$trans = Self::dxTranslateFilter($filter);
				$query->orWhere($filter[0], $trans[0],  $trans[1]);

			} else {

				if (isset($eager[$filter[0]])) {

					//kalo pake eager loading
					$expx = explode('/', $eager[$filter[0]]);

					$trans = Self::dxTranslateFilter($filter);

					$query->orWhereHas($expx[0], function($q) use ($expx, $filter, $trans){
						$q->where($expx[1], $trans[0],  $trans[1]);
					});
					
					
				} else {
					
					$trans = Self::dxTranslateFilter($filter);
					$query->where($filter[0], $trans[0],  $trans[1]);

				}


			}

		}

		return $query;

    }

	private static function dxTranslateFilter($filter){

		$trans = [];

		if($filter[1] == 'contains') {
			$trans[0] = 'like';
			$trans[1] = '%'.$filter[2].'%';
		} elseif($filter[1] == 'notcontains') {
			$trans[0] = 'not like';
			$trans[1] = '%'.$filter[2].'%';
		} elseif($filter[1] == 'startswith') {
			$trans[0] = 'like';
			$trans[1] = $filter[2].'%';
		} elseif($filter[1] == 'endswith') {
			$trans[0] = 'like';
			$trans[1] = '%'.$filter[2];
		} elseif($filter[1] == '=') {
			$trans[0] = '=';
			$trans[1] = $filter[2];
			//$query->where($filter[0], 'like',  '%'.$filter[2].'%');
		} elseif($filter[1] == '<>') {
			$trans[0] = '!=';
			$trans[1] = $filter[2];
		} elseif($filter[1] == '>') {
			$trans[0] = '>';
			$trans[1] = $filter[2];
		} elseif($filter[1] == '<') {
			$trans[0] = '<';
			$trans[1] = $filter[2];
		}  elseif($filter[1] == '>=') {
			$trans[0] = '>=';
			$trans[1] = $filter[2];
		} elseif($filter[1] == '<=') {
			$trans[0] = '<=';
			$trans[1] = $filter[2];
		} else {
			$trans[0] = '=';
			$trans[1] = $filter[2];
		}

		return $trans;
	}

	// =========================== DX API TRANSLATOR ======================================

	public static function dtGenAPI($qry, $param){

		$search = $param['search'];
        $filter = $param['filter'];
        $order = $param['order'];
        $kolom = $param['kolom'];

		if(!empty(trim($search))){
			$qry->where(function($q) use($search, $kolom){
				foreach($kolom as $key => $item){
					if($key == 0){
						$q->where($item, 'like', '%'.$search.'%');
					} else {
						$q->orWhere($item, 'like', '%'.$search.'%');
					}
				}
			});
		}

		if(is_array($filter)){

			$qry->where(function($q) use($filter){
				foreach($filter as $item){
					if(isset($item[0]) && isset($item[1]) && isset($item[2])){
						if(!empty(trim($item[0])) && !empty(trim($item[1])) && trim($item[2]) != ""){
							if($item[1] == "in"){
								$arr = explode(",", $item[2]);
								$q->whereIn($item[0], $arr);
							} else {
								$q->where($item[0], $item[1], $item[2]);
							}	
						}
					}
				}    
			});
		}
		

		if(is_array($order)){
			if(!empty($order[0] && !empty($order[1]))){
				if(!isset($order[2])){
					$qry->orderBy($order[0], $order[1]);
				}
			}
		}

		// dd($qry->dd());
		return $qry;
		
	}

	public static function getIPAddress() {
		//whether ip is from the share internet
		if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
					$ip = $_SERVER['HTTP_CLIENT_IP'];
		}
		//whether ip is from the proxy
		elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
					$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
		}
		//whether ip is from the remote address
		else{
				 $ip = $_SERVER['REMOTE_ADDR'];
		}

		return $ip;
	}
 

  	// public static function Audit(Request $req, $atype, $utype, $event, $usr, $old, $new){

	// 	$data = [
	// 		'auditable_id' 	 => $usr,
	// 		'auditable_type' => $atype,
	// 		'user_type'		 => $utype,
	// 		'event'			 => $event,
	// 		'old_values'	 => $old,
	// 		'new_values'	 => $new,
	// 		'url'			 => $req->fullUrl(),
	// 		'ip_address'	 => $req->getClientIp(),
	// 		'user_agent'	 => $req->userAgent(),
	// 		'created_at'	 => Carbon::now(),
	// 		'updated_at'	 => Carbon::now(),
	// 		'user_id'		 => $usr,
	// 	];

	// 	//create audit trail data
	// 	$details = Audit::create($data);
	// }
 

	public static function getOS($user_agent){

		$os_platform  = "Unknown OS Platform";

		$os_array     = array(
							'/windows nt 10/i'      =>  'Windows 10',
							'/windows nt 6.3/i'     =>  'Windows 8.1',
							'/windows nt 6.2/i'     =>  'Windows 8',
							'/windows nt 6.1/i'     =>  'Windows 7',
							'/windows nt 6.0/i'     =>  'Windows Vista',
							'/windows nt 5.2/i'     =>  'Windows Server 2003/XP x64',
							'/windows nt 5.1/i'     =>  'Windows XP',
							'/windows xp/i'         =>  'Windows XP',
							'/windows nt 5.0/i'     =>  'Windows 2000',
							'/windows me/i'         =>  'Windows ME',
							'/win98/i'              =>  'Windows 98',
							'/win95/i'              =>  'Windows 95',
							'/win16/i'              =>  'Windows 3.11',
							'/macintosh|mac os x/i' =>  'Mac OS X',
							'/mac_powerpc/i'        =>  'Mac OS 9',
							'/linux/i'              =>  'Linux',
							'/ubuntu/i'             =>  'Ubuntu',
							'/iphone/i'             =>  'iPhone',
							'/ipod/i'               =>  'iPod',
							'/ipad/i'               =>  'iPad',
							'/android/i'            =>  'Android',
							'/blackberry/i'         =>  'BlackBerry',
							'/webos/i'              =>  'Mobile'
						);


		foreach ($os_array as $regex => $value){
			if (preg_match($regex, $user_agent))
				$os_platform = $value;
		}

		return $os_platform;
	}
	 
	public static function getBrowser($user_agent) {

		global $user_agent;
	
		$browser        = "Unknown Browser";
	
		$browser_array = array(
								'/msie/i'      => 'Internet Explorer',
								'/firefox/i'   => 'Firefox',
								'/safari/i'    => 'Safari',
								'/chrome/i'    => 'Chrome',
								'/edge/i'      => 'Edge',
								'/opera/i'     => 'Opera',
								'/netscape/i'  => 'Netscape',
								'/maxthon/i'   => 'Maxthon',
								'/konqueror/i' => 'Konqueror',
								'/mobile/i'    => 'Handheld Browser'
						 );
	
		foreach ($browser_array as $regex => $value){
			if (preg_match($regex, $user_agent))
				$browser = $value;
		}
	
		return $browser;
	}

	public static function getUserDevice($user_agent){
		$os = Self::getOS($user_agent);
		$browser = Self::getOS($user_agent);
		return $os.' / '.$browser;
	}

	public static function reformatNoHp($no_hp){
		$no_hp = str_replace('-', '', $no_hp);
		$no_hp = str_replace('(', '', $no_hp);
		$no_hp = str_replace(')', '', $no_hp);
		$no_hp = str_replace('.', '', $no_hp);
		$no_hp = str_replace(' ', '', $no_hp);
		
		$reformat = null;
		if(!preg_match('/[^+0-9]/',trim($no_hp))){
			// cek apakah no hp karakter 1-3 adalah +62
			if(substr(trim($no_hp), 0, 3) == '+62'){
				$reformat = str_replace('+', '', trim($no_hp));
			}
			// cek apakah no hp karakter 1 adalah 0
			elseif(substr(trim($no_hp), 0, 1) == '0'){
				$reformat = '62'.substr(trim($no_hp), 1);
			}
		}

		return $reformat;
	}

	// public static function getUID() {
    //     try {
	// 		$payload = JWTAuth::parseToken()->getPayload() ? JWTAuth::parseToken()->getPayload() : 0;
	// 		$userId = $payload['id'];
			
	// 		return $userId;
	
    //     } catch (Exception $e) {
			
	// 		if(Auth::user()){
	// 			$userId = Auth::user()->id;
	// 		} else {
	// 			$userId = 0;
	// 		}

	// 		return $userId;

    //     } 
	// }

	public static function getYoutubeID($url)  {
		if(trim($url)){
			preg_match('/(http(s|):|)\/\/(www\.|)yout(.*?)\/(embed\/|watch.*?v=|)([a-z_A-Z0-9\-]{11})/i', $url, $results);
			if(isset($results[6])){
				$id = $results[6];
			} else {
				$id = "xxx";
			}
			return $id;
		}
		return "xxx";
	}

	public static function removeImageTag($content) {
		return preg_replace("/<img[^>]+\>/i", "(image) ", $content);
	}

	public static function url_exists1($url){
		$ch = curl_init($url);    
		curl_setopt($ch, CURLOPT_NOBODY, true);
		curl_exec($ch);
		$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);
	
	   return ($code == 200);
	}
	public static function url_exists($url){
		if (!$fp = curl_init($url)) return false;
		return true;
	}
	public static function url_exists2($url){
		$ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url );
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HEADER, 1);
        curl_setopt($ch, CURLOPT_NOBODY, 1);
        $output = curl_exec($ch);
        curl_close($ch);

        $headers = array();
        foreach(explode("\n",$output) as $line){
            $parts = explode(':' ,$line);
            if(count($parts) == 2){
                $headers[trim($parts[0])] = trim($parts[1]);
            }

        }

        return isset($headers["Content-Type"]) && strpos($headers['Content-Type'], 'image/') === 0;

	}
	public static function url_exists3($url){
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_NOBODY, true);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // follow redirects

		// Set a maximum timeout of 10 seconds to prevent the script from hanging
		curl_setopt($ch, CURLOPT_TIMEOUT, 10); 

		// Execute the request and get the HTTP status code
		curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

		curl_close($ch);

		// Check the HTTP status code
		if($httpCode >= 200 && $httpCode < 300) {
			// The file exists and the server returned a successful HTTP status code
			return true;
		} else {
			// The file does not exist or the server returned an error HTTP status code
			return false;
		}
	}

}