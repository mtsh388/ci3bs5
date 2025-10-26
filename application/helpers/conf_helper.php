<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('getBrowser')) {
	function getBreadcrumb($menu_tree, $current_link)
	{
		if ($current_link == 'dashboard') {
			$breadcrumb = ['Dashboard' => base_url('dashboard')]; // selalu mulai dari Dashboard
		} else {
			$breadcrumb = [];
			foreach ($menu_tree as $station) {
				// Cek menu langsung di station
				foreach ($station['menu'] ?? [] as $menu) {
					if ($menu['link'] == $current_link) {
						$breadcrumb[$station['nama']] = null;
						$breadcrumb[$menu['nama_menu']] = null;
						return $breadcrumb;
					}
				}

				// Cek modul
				foreach ($station['modul'] ?? [] as $modul) {
					foreach ($modul['menu'] ?? [] as $menu) {
						if ($menu['link'] == $current_link) {
							$breadcrumb[$station['nama']] = null;
							$breadcrumb[$modul['nama']] = null;
							$breadcrumb[$menu['nama_menu']] = null;
							return $breadcrumb;
						}
					}
				}
			}
		}


		return $breadcrumb;
	}

	function getBrowser()
	{
		$u_agent 	= $_SERVER['HTTP_USER_AGENT'];
		$bname 		= 'Unknown';
		$platform 	= 'Unknown';
		$version	= "";

		//First get the platform?
		if (preg_match('/linux/i', $u_agent)) {
			$platform = 'linux';
		} elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
			$platform = 'mac';
		} elseif (preg_match('/windows|win32/i', $u_agent)) {
			$platform = 'windows';
		}

		// Next get the name of the useragent yes seperately and for good reason
		if (preg_match('/MSIE/i', $u_agent) && !preg_match('/Opera/i', $u_agent)) {
			$bname = 'Internet Explorer';
			$ub = "MSIE";
		} elseif (preg_match('/Firefox/i', $u_agent)) {
			$bname = 'Mozilla Firefox';
			$ub = "Firefox";
		} elseif (preg_match('/Chrome/i', $u_agent)) {
			$bname = 'Google Chrome';
			$ub = "Chrome";
		} elseif (preg_match('/Safari/i', $u_agent)) {
			$bname = 'Apple Safari';
			$ub = "Safari";
		} elseif (preg_match('/Opera/i', $u_agent)) {
			$bname = 'Opera';
			$ub = "Opera";
		} elseif (preg_match('/Netscape/i', $u_agent)) {
			$bname = 'Netscape';
			$ub = "Netscape";
		}

		// finally get the correct version number
		$known = array('Version', $ub, 'other');
		$pattern = '#(?<browser>' . join('|', $known) .
			')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
		if (!preg_match_all($pattern, $u_agent, $matches)) {
			// we have no matching number just continue
		}

		// see how many we have
		$i = count($matches['browser']);
		if ($i != 1) {
			//we will have two since we are not using 'other' argument yet
			//see if version is before or after the name
			if (strripos($u_agent, "Version") < strripos($u_agent, $ub)) {
				$version = $matches['version'][0];
			} else {
				$version = $matches['version'][1];
			}
		} else {
			$version = $matches['version'][0];
		}

		// check if we have a number
		if ($version == null || $version == "") {

			$version = "?";
		}

		return array(
			'userAgent' => $u_agent,
			'name'      => $bname,
			'version'   => $version,
			'platform'  => $platform,
			'pattern'    => $pattern
		);
	}
}
if (!function_exists('encrypt')) {
	function encrypt($stringArray, $key = "dtgw3135ek0l4h")
	{
		$string = base64_encode(strtr(base64_encode(serialize($stringArray)), '+/=', '-_,'));
		return str_replace('=', '', $string);
	}
}
if (!function_exists('decrypt')) {
	function decrypt($stringArray, $key = "dtgw3135ek0l4h")
	{
		$array_decode 	= base64_decode($stringArray);
		$string_decode 	= unserialize(rtrim(base64_decode(strtr($array_decode, '-_,', '+/=')), "\0"));
		if ($string_decode === FALSE) {
			redirect('error_page');
		} else {
			return $string_decode;
		}
	}
}
if (!function_exists('html_decode')) {
	function html_encode($data)
	{
		@$filter_sql = stripslashes(strip_tags(htmlspecialchars(trim($data), ENT_QUOTES)));
		return $filter_sql;
	}
}

if (!function_exists('html_decode')) {
	function html_decode($data)
	{
		@$filter_sql = html_entity_decode(str_replace("&AMP;", "&amp;", $data), ENT_QUOTES);
		return $filter_sql;
	}
}

if (!function_exists('numberofdays')) {
	function numberofdays($date1, $date2)
	{
		$now 		= strtotime($date2);
		$your_date 	= strtotime($date1);
		$datediff 	= $now - $your_date;
		return floor($datediff / (60 * 60 * 24));
	}
}

if (!function_exists('get_format_nominal')) {
	function get_format_nominal($angka)
	{
		if (isset($angka)) {
			if (is_numeric($angka)) {
				if (is_float($angka) || strpos($angka, ".") !== false) {

					$digit_decimal = (int) strpos(strrev(floatval($angka)), ".");
					if ($digit_decimal <= 3) {
						$digit = $digit_decimal;
					} else {
						$digit = 3;
					}
					$format = number_format($angka, $digit, ".", ",");
				} else {
					$format = number_format($angka, 0, ".", ",");
				}
			} else {
				$format = $angka;
			}
		} else {
			$format = '-';
		}
		return $format;
	}
}

if (!function_exists('get_format_nominal_minus')) {
	function get_format_nominal_minus($angka)
	{
		if (isset($angka)) {
			if ($angka < 0) {
				if (is_float($angka) || strpos($angka, ".") !== false) {

					$digit_decimal = (int) strpos(strrev(floatval(abs($angka))), ".");
					if ($digit_decimal <= 3) {
						$digit = $digit_decimal;
					} else {
						$digit = 3;
					}
					$format = number_format(abs($angka), $digit, ".", ",");
				} else {
					$format = number_format(abs($angka), 0, ".", ",");
				}
				$format = '-' . $format . '';
			} else {
				if (is_numeric($angka)) {
					if (is_float($angka) || strpos($angka, ".") !== false) {

						$digit_decimal = (int) strpos(strrev(floatval($angka)), ".");
						if ($digit_decimal <= 3) {
							$digit = $digit_decimal;
						} else {
							$digit = 3;
						}
						$format = number_format($angka, $digit, ".", ",");
					} else {
						$format = number_format($angka, 0, ".", ",");
					}
				} else {
					$format = $angka;
				}
			}
		} else {
			$format = '-';
		}
		return $format;
	}
}

if (!function_exists('get_format_terbilang')) {
	function get_format_terbilang($nilai)
	{
		if ($nilai < 0) {
			$hasil = "minus " . trim(get_format_penyebut(abs($nilai))); // Menggunakan abs() agar tidak ada tanda negatif
		} else {
			$hasil = trim(get_format_penyebut($nilai));
		}
		return ucfirst($hasil); // Huruf pertama menjadi kapital
	}
}

if (!function_exists('get_format_penyebut')) {
	function get_format_penyebut($nilai)
	{
		$nilai = abs($nilai);
		$angka = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
		$temp = "";

		if ($nilai < 12) {
			$temp = " " . $angka[$nilai];
		} elseif ($nilai < 20) {
			$temp = get_format_penyebut($nilai - 10) . " belas ";
		} elseif ($nilai < 100) {
			$temp = get_format_penyebut($nilai / 10) . " puluh " . get_format_penyebut($nilai % 10);
		} elseif ($nilai < 200) {
			$temp = " seratus " . get_format_penyebut($nilai - 100);
		} elseif ($nilai < 1000) {
			$temp = get_format_penyebut($nilai / 100) . " ratus " . get_format_penyebut($nilai % 100);
		} elseif ($nilai < 2000) {
			$temp = " seribu " . get_format_penyebut($nilai - 1000);
		} elseif ($nilai < 1000000) {
			$temp = get_format_penyebut($nilai / 1000) . " ribu " . get_format_penyebut($nilai % 1000);
		} elseif ($nilai < 1000000000) {
			$temp = get_format_penyebut($nilai / 1000000) . " juta " . get_format_penyebut($nilai % 1000000);
		} elseif ($nilai < 1000000000000) {
			$temp = get_format_penyebut($nilai / 1000000000) . " miliar " . get_format_penyebut($nilai % 1000000000);
		} elseif ($nilai < 1000000000000000) {
			$temp = get_format_penyebut($nilai / 1000000000000) . " triliun " . get_format_penyebut($nilai % 1000000000000);
		}
		return trim($temp);
	}
}

if (!function_exists('jamDigital')) {
	function jamDigital()
	{
		echo '
		<script type="text/javascript">
			tday  	= new Array("Minggu","Senin","Selasa","Rabu","Kamis","Jum\'at","Sabtu");
			tmonth	= new Array("Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sept","Okt","Nov","Des");
		
			window.onload = function () {jam();}
			function jam(){
				
				var e 	= document.getElementById("jam"),
				dData 	= new Date();
				
				nday  	= dData.getDay();
				nmonth 	= dData.getMonth();
				
				ndate   = dData.getDate() < 10 ? "0" +dData.getDate() : dData.getDate();
				nyear 	= dData.getYear() < 1000 ? dData.getYear()+1900 : dData.getYear();
				nhour	= dData.getHours() < 10 ? "0" +dData.getHours() : dData.getHours();
				nmin	= dData.getMinutes() < 10 ? "0" +dData.getMinutes() : dData.getMinutes();
				nsec	= dData.getSeconds() < 10 ? "0" +dData.getSeconds() : dData.getSeconds();
				
				e.innerHTML=tday[nday]+", "+ndate+" "+tmonth[nmonth]+" "+nyear+" | "+nhour+":"+nmin+":"+nsec+"";
				setTimeout("jam()", 1000);
			}
		</script>
		<span id="jam"></span>';
	}
}
if (!function_exists('check_delete_validation')) {
	function check_delete_validation($table, $conditions = [], $relations = NULL)
	{
		$CI = &get_instance();
		$CI->load->database();
		$query = $CI->db->get_where($table, $conditions);
		if ($query->num_rows() == 0) {
			return false;
		}

		if (is_null($relations) || empty($relations)) {
			return true;
		}

		foreach ($relations as $relation_table => $relation_conditions) {
			$related_query = $CI->db->get_where($relation_table, $relation_conditions);
			if ($related_query->num_rows() > 0) {
				return false;
			}
		}
		return true;
	}
}

if (!function_exists('safeUnlink')) {
	/**
	 * Backup file sebelum hapus
	 * @param string $filepath - Path relatif dari file
	 * @param string $backupDir - Folder backup relatif dari root
	 */
	function safeUnlink($filepath, $backupDir = 'assets/file/backup/')
	{
		if (!empty($filepath)) {
			$fullPath = FCPATH . $filepath;
			if (file_exists($fullPath) && is_file($fullPath)) {
				// Buat folder backup jika belum ada
				$backupPath = FCPATH . $backupDir;
				if (!is_dir($backupPath)) {
					mkdir($backupPath, 0755, true);
				}

				$backupFile = $backupPath . basename($filepath);
				if (copy($fullPath, $backupFile)) {
					unlink($fullPath); // Hapus setelah backup sukses
				}
			}
		}
	}
}

if (!function_exists('restoreFile')) {
	/**
	 * Restore file dari backup
	 * @param string $filename - Nama file (tanpa path)
	 * @param string $originalDir - Direktori asli relatif dari root
	 * @param string $backupDir - Direktori backup relatif dari root
	 */
	function restoreFile($filename, $originalDir, $backupDir = 'assets/file/backup/')
	{
		$backupPath = FCPATH . $backupDir . $filename;
		$originalPath = FCPATH . $originalDir . $filename;

		if (file_exists($backupPath) && is_file($backupPath)) {
			if (!is_dir(FCPATH . $originalDir)) {
				mkdir(FCPATH . $originalDir, 0755, true);
			}

			return copy($backupPath, $originalPath); // kembalikan file
		}
		return false;
	}
}
