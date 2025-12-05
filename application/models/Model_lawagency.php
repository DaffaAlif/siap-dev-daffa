<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Model_lawagency extends CI_model
{
	 
	 function __construct()
    {
        parent::__construct();
      	 $this->db2 = $this->load->database('db2', TRUE);
    }
    function priksa($cif)
    {
    	$query = "SELECT A.CUST_TYPE, A.FULL_NAME FROM EDW.CUSTOMER_LATEST A WHERE CIF_NO = '$cif' ";
			return $this->db2->query($query);
    }
	
	public function lampiran_retail($period, $cif){
	
			$data = "SELECT 
			to_char(cl.AS_OF_DT,'YYYY-MM-DD') AS Latest_update,
			'x-'||dcm.CUSTOMER_CODE AS CIF_No,
			CONCAT(dcm.NAME_1, dcm.NAME_2) AS nama_nasabah,
			DCM.PLACE_BIRTH AS tempat_lahir,
			TO_CHAR(CL.DOB,'YYYY-MM-DD') AS tanggal_lahir,
			ln2.NMNEGARA AS warga_negara,
			'x-'||CASE 
				WHEN cl.hp LIKE '62%' THEN 'x-'||CONCAT('+', cl.hp)
				ELSE cl.hp
			END AS no_hp,
			dcm.MARITAL_STATUS AS status_pernikahan,
			le.EDUCATION_DESC AS pendidikan,
			lr.RELIGION_NM AS agama,
			CASE
				WHEN cl.gender = 'MALE' THEN 'Laki-Laki'
				ELSE 'Perempuan'
			END AS jenis_kelamin,
			dcm.MOTH_MAIDEN AS nama_ibu,
			CASE 
				WHEN CL.NATIONALITY = 'ID' THEN 'Y' 
				ELSE 'N' 
			END PENDUDUK,
			DCM.TAXABLE  AS FLAG_PAJAK,
			dcm.TAX_ID AS no_npwp,
			CASE 
				WHEN cl.CUST_TYPE = 'R' THEN 'Individual'
				ELSE lbt.BADANUSAHADESC 
			END AS kelompok_nasabah,
			cl.CUST_TYPE AS tipe_nasabah,
			dcm.PRIORITY_FLAG AS flag_nasabah_prioritas,
			'' AS tanggal_menjadi_prioritas,
			ln2.NMNEGARA AS bahasa_digunakan,
			to_char(cl.CUSTOMER_SINCE, 'YYYY-MM-DD') AS customer_since,
			to_char(to_date(dcm.CONTACT_DATE, 'YYYY-MM-DD'), 'YYYY-MM-DD') AS tanggal_perubahan_data,
			'x-'||cl.ALT_CUST_ID AS no_alternatif,
			dcm.LEGAL_TYPE AS jenis_identitas,
			'x-'||dcm.LEGAL_ID_NO AS no_identitas,
			to_char(to_date(dcm.EXPIRY_DTE_ID, 'YYYY-MM-DD'), 'YYYY-MM-DD') AS tanggal_exp_id,
			dcm.ADDR_STREET AS Alamat_Alternatif1,
			dcm.ADDR_RT_RW AS RT_RW1,
			dcm.ADDR_STREET AS Alamat_Alternatif1,
			dcm.ADDR_RT_RW AS RT_RW1,
			ld2.PROPINSI AS Provinsi1,
			'' AS Kelurahan1,
			dcm.ADDR_MUNICIPAL AS Kecamatan1,
			ln2.NMNEGARA AS Negara1,
			ld2.DATI2_NM AS Kota_Kabupaten1,
			'x-'||dcm.ADDR_POST_CODE AS Kode_Pos1,
			cl.ADDRESS AS alamat_identitas,
			cl.RT_RW AS rt_rw_identitas,
			cl.KELURAHAN AS kelurahan_identitas,
			cl.KECAMATAN AS kecamatan_identitas,
			ld.DATI2_NM AS kota_identitas,
			'x-'||cl.KODEPOS AS kode_pos_identitas,
			ld.PROPINSI AS provisi_identitas,
			CASE 
				WHEN LENGTH(cl.PROPINSI) > 2 THEN 'Indonesia'
				ELSE cl.nationality
			END AS negara_identitas,
			dcm.EMPLOYERS_ADD AS alamat_tempat_bekerja,
			dcm.ADDR_PHONE_AREA AS kode_area,
			'x-'||dcm.ADDR_PHONE_NO AS no_telepon,
			'x-'||dcm.OFF_PHONE AS no_telepon_kantor,
			dcm.EMPLOYMENT_STATUS AS status_pekerjaan,
			dcm.OCCUPATION AS jabatan,
			lj.JOB_DESC AS pekerjaan,
			dcm.EMPLOYERS_NAME AS nama_perusahaan,
			dcm.EMPLOYERS_ADD AS alamat_perusahaan,
			'x-'||dcm.EMPLOYERS_BUSS AS bidang_usaha,
			'x-'||dcm.OFF_PHONE AS telepon_kantor,
			rsd.SUMBERDANADESC  AS sumber_dana,
			'' AS sumber_dana_lainnya,
			LFSA.FUND_SOURCE_NM AS jumlah_sumber_dana
			FROM EDW.DS_CUSTOMER_MASTER dcm 
			LEFT JOIN edw.LOOKUP_EDUCATION le ON le.EDUCATION_CD = dcm.EDUCATION 
			LEFT JOIN EDW.LOOKUP_RELIGION lr ON lr.RELIGION_CD = dcm.RELIGION 
			LEFT JOIN EDW.CUSTOMER_LATEST cl ON cl.CIF_NO = dcm.CUSTOMER_CODE
			LEFT JOIN edw.LOOKUP_JOB lj ON lj.JOB_ID = dcm.JOB_TITLE
			LEFT JOIN edw.LOOKUP_FUND_SOURCE_AMT lfsa ON lfsa.FUND_SOURCE_CD = dcm.FUND_SOURCE_AMT
			LEFT JOIN edw.LOOKUP_NEGARA ln2 ON ln2.KDNEGARA = dcm.RESIDENCE AND ln2.KDNEGARA = dcm.ADDR_COUNTRY
			LEFT JOIN edw.LOOKUP_DATI2 ld ON ld.DATI2_CD = cl.KABUPATEN
			LEFT JOIN edw.LOOKUP_DATI2 ld2 ON ld2.DATI2_CD = dcm.ADDR_DISTRICT
			LEFT JOIN edw.LOOKUP_BUSINESS_TYPE lbt ON LBT.BADANUSAHACODE = dcm.BUSINESS_TYPE 
			LEFT JOIN edw.REF_SUMBER_DANA rsd ON RSD.IDSUMBERDANA = dcm.FUND_SOURCE 
			LEFT JOIN edw.LOOKUP_KODEPOS_DATI2 lkd ON lkd.DATI2_CD = dcm.ADDR_MUNICIPAL 
			WHERE dcm.CUSTOMER_CODE = '$cif'";
			return $this->db2->query($data);
		
	}
	
	function lampiran_5_rekening($cif){
		$query = "SELECT DISTINCT d.ACCOUNT_NO as no_rekening
		FROM edw.DEPOSITS_LATEST d 
		WHERE d.CIF_NO = '$cif'";
		return $this->db2->query($query);
	}
	
	function lampiran_corporate($period, $cif)
	{
			$query = "SELECT
			'x-'||c.CIF_NO AS no_cif_nasabah,
			lbt.BADANUSAHADESC AS bentuk_badan_usaha,
			c.FULL_NAME AS nama_perusahaan,
			CASE
			WHEN c.NATIONALITY = 'ID' THEN 'Y'
			ELSE 'N'
			END AS PENDUDUK,
			dcm.TAXABLE AS flag_pajak,
			'x-'||c.TAX_ID AS no_npwp,
			'' AS laporan_keuangan,
			'' AS deskripsi_kegiatan_usaha,
			dse.DESCRIPTION AS bidang_usaha,
			CASE
			WHEN c.CUST_TYPE = 'C' THEN 'Perusahaan Lainnya'
			ELSE lbt.BADANUSAHADESC
			END AS kelompok_nasabah,
			ln2.NMNEGARA AS warga_negara,
			c.CUST_TYPE AS tipe_nasabah,
			c.PRIORITY_FLAG AS flag_nasabah_priority,
			ln2.NMNEGARA AS bahasa_digunakan,
			to_char(c.CUSTOMER_SINCE, 'YYYY-MM-DD') AS tanggal_buka_cif,
			'' AS tanggal_perubahan_data,
			c.ALT_CUST_ID AS no_alternate,
			c.EMAIL_1 AS email,
			--	DATA alamat dan telepon
			c.ADDRESS AS alamat,
			c.RT_RW,
			c.KELURAHAN,
			c.KECAMATAN,
			ld.DATI2_NM AS kota_kabupaten,
			'x-'||c.KODEPOS as KODEPOS,
			ld.PROPINSI,
			ln2.NMNEGARA AS negara,
			--	informasi telepon perusahaan
			c.ADDR_PHONE_NO AS no_telepon,
			'' AS fax,
			'x-'||c.HP AS no_handphone,
			--	alamat alternative
			ln2.NMNEGARA AS negara,
			RSD.SUMBERDANADESC AS sumber_dana,
			lfsa.FUND_SOURCE_NM AS jumlah_sumber_dana,
			-- akta pendirian
			dcm.FIRST_REG_NO AS no_akta_pendirian,
			to_char(to_date(dcm.FIRST_REG_DATE, 'YYYY-MM-DD'), 'YYYY-MM-DD') AS tanggal_akta_pendirian
			FROM  edw.CUSTOMER_LATEST c
			LEFT JOIN edw.DS_CUSTOMER_MASTER dcm ON dcm.CUSTOMER_CODE = c.CIF_NO
			LEFT JOIN edw.D_SECTOR_ECONOMI dse ON dse.ECOSECTOR_CD =c.SID_ECO_SECTOR 
			LEFT JOIN edw.LOOKUP_DATI2 ld ON ld.DATI2_CD = c.KABUPATEN  
			LEFT JOIN edw.LOOKUP_BUSINESS_TYPE lbt ON LBT.BADANUSAHACODE = dcm.BUSINESS_TYPE
			LEFT JOIN edw.LOOKUP_NEGARA ln2 ON ln2.KDNEGARA = c.NATIONALITY
			LEFT JOIN edw.REF_SUMBER_DANA rsd ON rsd.IDSUMBERDANA = dcm.FUND_SOURCE
			LEFT JOIN edw.LOOKUP_FUND_SOURCE_AMT lfsa ON lfsa.FUND_SOURCE_CD = dcm.FUND_SOURCE_AMT
			WHERE c.CIF_NO =  '$cif' ";
        return $this->db2->query($query);

	}

	function lampiran_legalitas($cif)
	{
		$query = "SELECT
		cleg.jenis,
		cleg.legalid AS nomor_dokumen,
		to_char(to_date(cleg.LEGALON, 'YYYY-MM-DD'), 'YYYY-MM-DD') AS tanggal_terbit,
		CASE 
			WHEN cleg.jenis != '' THEN to_char(cleg.legalof, 'YYYY-MM-DD')
			ELSE '-'
		END AS tanggal_expired
		FROM edw.customer_legalitas cleg
		WHERE cleg.RECID = '$cif' ";
		return $this->db2->query($query);
	}
	
	function lampiran_akta($cif)
	{
		$query = "WITH cte AS (
			SELECT 
			cl.RECID, 
			CASE 
				WHEN cl.jenis LIKE 'INCORP.CERT' THEN 'Akta'
				ELSE ''
			END AS jenis_dokumen_akta,
			CASE 
				WHEN cl.jenis = 'INCORP.CERT' THEN cl.legalid
				ELSE ''
			END AS nomor_dokumen_akta,
			CASE
				WHEN cl.jenis = 'INCORP.CERT' THEN cl.legalon
				ELSE ''
			END AS tanggal_terbit_akta
			FROM edw.CUSTOMER_LEGALITAS cl 
		)
		SELECT jenis_dokumen_akta, nomor_dokumen_akta, tanggal_terbit_akta
		FROM cte
		WHERE RECID = '$cif' AND jenis_dokumen_akta <> NULL
		";
		return $this->db2->query($query);
	}
	function lampiran_pengurus($cif)
	{
		$query = "SELECT
		cbd.BD_NAME AS nama_pengurus,
		CASE 
			WHEN cbd.BD_GENDER = 'MALE' THEN 'Laki-Laki'
			ELSE 'Perempuan'
		END AS jenis_kelamin_pengurus,
		cm.desc_management AS jabatan_pengurus,
		CASE
		WHEN cbd.AML_LEGAL_TYPE = 'KTP' THEN cbd.BD_LEG_ID
		ELSE '0'
		END AS no_ktp_pengurus,
		cbd.BD_ID_EXP_DTE AS jenis_pekerjaan_pengurus,
		cbd.BD_TAX_NO AS no_npwp_pengurus,
		cbd.BD_ADDRESS AS alamat_pengurus,
		cbd.BD_TOWN_CNTRY AS kelurahan_pengurus,
		cbd.BD_COUNTRY AS kecamatan_pengurus,
		ld2.DATI2_NM AS kota_pengurus
		FROM edw.customer_boarddirector cbd
		LEFT JOIN edw.CUSTOMER_MANAGEMENT cm ON cm.id_management = cbd.bd_position
		LEFT JOIN edw.LOOKUP_DATI2 ld2 ON ld2.DATI2_CD = cbd.bd_district_cd
		WHERE cbd.CIF = '$cif' ";
		return $this->db2->query($query);
	}
	function lampiran_pemilik($cif)
	{
		$query = "SELECT 
		co.OW_NAME AS nama_pemilik,
		CASE 
			WHEN co.OW_GENDER = 'MALE' THEN 'Laki-Laki'
			ELSE 'Perempuan'
		END AS jenis_kelamin_pemilik,
		cm.desc_management AS jabatan_pemilik,
		co.OW_LEG_ID AS no_ktp_pemilik,
		co.OW_ID_EXP_DTE AS jenis_pekerjaan_pemilik,
		co.OW_TAX_NO AS no_npwp_pemilik,
		co.OW_ADDRESS AS alamat_pemilik,
		co.OW_TOWN_CNTRY AS kelurahan_pemilik,
		co.OW_COUNTRY AS kecamatan_pemilik,
		ld2.DATI2_NM AS kota_pemilik,
		'' AS pangsa_kepemilikan
		FROM edw.customer_owner co
		LEFT JOIN edw.LOOKUP_DATI2 ld2 ON ld2.DATI2_CD = co.OW_DISTRICT_CD
		LEFT JOIN edw.CUSTOMER_MANAGEMENT cm ON cm.id_management = co.OW_POSITION
		WHERE co.CIF = '$cif' ";
		return $this->db2->query($query);
	}
	
	public function lampiran_6($period, $nocif){
		$data = "SELECT 
		'x'||d.ACCOUNT_NO AS no_rekening, 
		dp.PRODUCT_DESC AS nama_produk,
		CAST(d.SALDO_AKHIR_ORIG AS BIGINT) as saldo_akhir,
		to_char(d.AS_OF_DT, 'DD-MM-YYYY') AS tanggal_posisi
		FROM edw.DEPOSITS_LATEST d 
		LEFT JOIN edw.D_PRODUCT dp ON dp.PRODUCT_KEY = d.PRODUCT_CD 
		WHERE d.CIF_NO = '$nocif' AND d.AS_OF_DT = '$period';
		";
		
		return $this->db2->query($data);
	}
	
	public function lampiran_6_full($period, $nocif)
	{
		$query = "SELECT DISTINCT
			'x'||d.CIF_NO as nomor_cif,
			'x'||cl.ALT_CUST_ID as no_rekening_legacy,
			concat('`',d.ACCOUNT_NO) AS no_rekening, 
			d.NAMA AS nama_tercetak, 
			'x'||d.PRODUCT_CD AS kode_produk, 
			dp.PRODUCT_DESC AS nama_produk,
			d.CCY AS mata_uang,
			d.SALDO_AKHIR_ORIG as saldo_akhir,
			to_char(d.AS_OF_DT, 'DD-MM-YYYY') AS tanggal_saldo,
			CASE 
				WHEN LENGTH(dala.AMOUNT) > 1 THEN dala.AMOUNT 
				ELSE 0
			END AS saldo_terblokir,
			CASE 
				WHEN LENGTH(das.INACTIV_MARKER) = 1 THEN 'Inactive'
				ELSE 'Active'
			END AS status,
			to_char(d.TGL_BUKA, 'DD-MM-YYYY') AS Tanggal_Buka,
			CASE 
				WHEN d.TGL_TUTUP <> '' THEN to_char(d.TGL_TUTUP, 'DD-MM-YYYY')
				ELSE '-'
			END AS Tanggal_Tutup,
			lb.BRANCH_NM AS cabang_pembuka
		FROM edw.DEPOSITS_LATEST d 
		LEFT JOIN edw.D_PRODUCT dp ON dp.PRODUCT_KEY = d.PRODUCT_CD 
		LEFT JOIN edw.CUSTOMER_LATEST cl ON cl.CIF_NO = d.CIF_NO 
		LEFT JOIN edw.LOOKUP_BRANCH lb ON lb.BRANCH_CD = d.BRANCH_CD
		LEFT JOIN edw.DEPOSITS_ALL da ON da.ACCOUNT_NO = d.ACCOUNT_NO
		LEFT JOIN edw.DS_ACCOUNT_SHORT das ON das.CUSTOMER = d.CIF_NO
		LEFT JOIN edw.DS_AC_LOCKED_AMT dala ON dala.ACCOUNT = d.ACCOUNT_NO
		WHERE d.CIF_NO = '$nocif' AND d.AS_OF_DT = '$period'
		";
		
		return $this->db2->query($query);
	}
	
	public function lampiran_6_full_kpk($period, $nocif)
	{
		$query = "SELECT DISTINCT
			CONCAT('`', CAST(CAST(cl.LEGAL_ID_NO AS CHAR(50)) AS varchar(50))) AS nik_nasabah,
			cl.FULL_NAME AS nama_nasabah,
			dp.PRODUCT_DESC AS jenis_produk,
			CASE 
				WHEN LENGTH(das.INACTIV_MARKER) = 1 THEN 'Inactive'
				ELSE 'Active'
			END AS status_rekening,
			CONCAT('`',d.ACCOUNT_NO) AS no_rekening,
			to_char(d.TGL_BUKA, 'DD-MM-YYYY') AS Tanggal_Buka_akun,
			CASE 
				WHEN d.TGL_TUTUP <> '' THEN to_char(d.TGL_TUTUP, 'DD-MM-YYYY')
				ELSE '-'
			END AS Tanggal_Tutup_akun,
			d.CCY AS mata_uang,
			to_char(d.AS_OF_DT, 'DD-MM-YYYY') AS tanggal_saldo,
			d.SALDO_AKHIR_ORIG AS nilai_saldo,
			lb.BRANCH_NM AS keterangan_lain
			FROM edw.DEPOSITS_LATEST d 
			LEFT JOIN edw.CUSTOMER_LATEST cl ON cl.CIF_NO = d.CIF_NO 
			LEFT JOIN edw.D_PRODUCT dp ON dp.PRODUCT_KEY = d.PRODUCT_CD 
			LEFT JOIN edw.LOOKUP_BRANCH lb ON lb.BRANCH_CD = d.BRANCH_CD
			LEFT JOIN edw.DEPOSITS_ALL da ON da.ACCOUNT_NO = d.ACCOUNT_NO
			LEFT JOIN edw.DS_ACCOUNT_SHORT das ON das.CUSTOMER = d.CIF_NO
			LEFT JOIN edw.DS_AC_LOCKED_AMT dala ON dala.ACCOUNT = d.ACCOUNT_NO
			WHERE d.CIF_NO = '$nocif' AND d.AS_OF_DT = '$period';
		";
		
		return $this->db2->query($query);
	}
	
	public function lampiran_6_loan($period, $nocif){
		$data = "SELECT 
			l.LOAN_NO AS no_pembiayaan,
			dp.PRODUCT_DESC AS nama_produk,
			CAST(l.SISA_POKOK AS BIGINT) AS os_pokok,
			TO_CHAR(l.AS_OF_DT, 'DD-MM-YYYY') AS tanggal_posisi
		FROM edw.LOAN_LATEST l 
		LEFT JOIN edw.CUSTOMER_LATEST cl ON cl.CIF_NO = l.CIF_NO 
		LEFT JOIN edw.D_PRODUCT dp ON dp.PRODUCT_KEY = l.PRODUCT_TYPE 
		LEFT JOIN edw.LOOKUP_BRANCH lb ON lb.BRANCH_CD = l.BRANCH_CD
		WHERE l.CIF_NO = '$nocif' and l.AS_OF_DT = '$period'
		";
		
		return $this->db2->query($data);
	}
	
	public function lampiran_6_loan_full($period, $nocif){
		$data = "SELECT 
			to_char(l.AS_OF_DT, 'DD-MM-YYYY') AS as_of_dt,
			l.LOAN_NO AS no_pembiayaan,
			cl.FULL_NAME AS nama_nasabah,
			l.PRODUCT_TYPE AS kode_produk,
			dp.PRODUCT_DESC AS nama_produk,
			l.CCY AS mata_uang,
			CAST(l.POKOK_AWAL_ORI AS BIGINT) AS pencairan_awal,
			CAST(l.SISA_POKOK AS BIGINT) AS OS_POKOK,
			l.KOLEKTIBILITAS AS kolektabilitas,
			to_char(l.TGL_BUKA, 'DD-MM-YYYY') AS tanggal_pencairan,
			to_char(l.TGL_JTEMPO, 'DD-MM-YYYY') AS tanggal_jatuh_tempo,
			lb.BRANCH_NM AS cabang_pembuka
		FROM edw.LOAN_LATEST l 
		LEFT JOIN edw.CUSTOMER_LATEST cl ON cl.CIF_NO = l.CIF_NO 
		LEFT JOIN edw.D_PRODUCT dp ON dp.PRODUCT_KEY = l.PRODUCT_TYPE 
		LEFT JOIN edw.LOOKUP_BRANCH lb ON lb.BRANCH_CD = l.BRANCH_CD
		WHERE l.CIF_NO = '$nocif' and l.AS_OF_DT = '$period'
		";
		
		return $this->db2->query($data);
	}
	
    public function lampiran_6_old($nocif)
    {        
    	$data = "SELECT
    	'x'||d.ACCOUNT_NO AS no_rekening,
    	d.NAMA AS nama_tercetak,
    	'x'||d.PRODUCT_CD AS kode_produk,
    	dp.PRODUCT_DESC AS nama_produk,
    	d.CCY AS mata_uang,
		round(CAST(d.SALDO_AKHIR_ORIG AS Decimal(10,2))) AS Saldo,
    	CASE
    	WHEN LENGTH(dala.AMOUNT) > 1 THEN dala.AMOUNT
    	ELSE 0
    	END AS saldo_terblokir,
    	CASE
    	WHEN LENGTH(das.INACTIV_MARKER) = 1 THEN 'Inactive'
    	ELSE 'Active'
    	END AS status,
    	to_char(d.TGL_BUKA, 'YYYY-MM-DD') AS Tanggal_Buka,
		CASE 
			WHEN d.TGL_TUTUP <> '' THEN to_char(d.TGL_TUTUP, 'YYYY-MM-DD')
			ELSE '-'
		END AS Tanggal_Tutup,
    	lb.BRANCH_NM AS cabang_pembuka
    	FROM edw.DEPOSITS_LATEST d
    	LEFT JOIN edw.D_PRODUCT dp ON dp.PRODUCT_KEY = d.PRODUCT_CD
    	LEFT JOIN edw.LOOKUP_BRANCH lb ON lb.BRANCH_CD = d.BRANCH_CD
    	LEFT JOIN edw.DEPOSITS_ALL da ON da.ACCOUNT_NO = d.ACCOUNT_NO
    	LEFT JOIN edw.DS_ACCOUNT_SHORT das ON das.CUSTOMER = d.CIF_NO
    	LEFT JOIN edw.DS_AC_LOCKED_AMT dala ON dala.ACCOUNT = d.ACCOUNT_NO
    	WHERE d.CIF_NO = '$nocif' ";
        return $this->db2->query($data);
    }
}
