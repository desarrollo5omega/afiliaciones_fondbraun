<?php 
/**
* clase que genera la insercion y edicion  de formarizona en la base de datos
*/
class Administracion_Model_DbTable_Formarizona extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'form_arizona';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'arizona_id';

	/**
	 * insert recibe la informacion de un formarizona y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$arizona_ambulatory = $data['arizona_ambulatory'];
		$arizona_behavorial = $data['arizona_behavorial'];
		$arizona_brising = $data['arizona_brising'];
		$arizona_cane = $data['arizona_cane'];
		$arizona_cog_bed = $data['arizona_cog_bed'];
		$arizona_cog_dressing = $data['arizona_cog_dressing'];
		$arizona_cog_glasses = $data['arizona_cog_glasses'];
		$arizona_cog_hearing = $data['arizona_cog_hearing'];
		$arizona_cog_laundry = $data['arizona_cog_laundry'];
		$arizona_cog_other_two = $data['arizona_cog_other_two'];
		$arizona_cog_shoes = $data['arizona_cog_shoes'];
		$arizona_cog_writing = $data['arizona_cog_writing'];
		$arizona_diagnoses = $data['arizona_diagnoses'];
		$arizona_form_date = $data['arizona_form_date'];
		$arizona_hours = $data['arizona_hours'];
		$arizona_hoyer = $data['arizona_hoyer'];
		$arizona_medication = $data['arizona_medication'];
		$arizona_physchological = $data['arizona_physchological'];
		$arizona_planned = $data['arizona_planned'];
		$arizona_request = $data['arizona_request'];
		$arizona_skincheck_coordinates = $data['arizona_skincheck_coordinates'];
		$arizona_skincheck_date = $data['arizona_skincheck_date'];
		$arizona_skincheck_date_input = $data['arizona_skincheck_date_input'];
		$arizona_skincheck_details = $data['arizona_skincheck_details'];
		$arizona_skincheck_image = $data['arizona_skincheck_image'];
		$arizona_skincheckcode = $data['arizona_skincheckcode'];
		$arizona_skincheckcolor = $data['arizona_skincheckcolor'];
		$arizona_skincheckmoisure = $data['arizona_skincheckmoisure'];
		$arizona_skinchecktemperature = $data['arizona_skinchecktemperature'];
		$arizona_skincheckturgor = $data['arizona_skincheckturgor'];
		$arizona_skincheckurl = $data['arizona_skincheckurl'];
		$arizona_sugeries = $data['arizona_sugeries'];
		$arizona_text_cane = $data['arizona_text_cane'];
		$arizona_text_hoyer = $data['arizona_text_hoyer'];
		$arizona_text_walker = $data['arizona_text_walker'];
		$arizona_text_wheel = $data['arizona_text_wheel'];
		$arizona_treatment = $data['arizona_treatment'];
		$arizona_walker = $data['arizona_walker'];
		$arizona_wheel = $data['arizona_wheel'];
		$arizona_resident_id = $data['arizona_resident_id'];
		$arizona_service_date = $data['arizona_service_date'];
		$arizona_dob = $data['arizona_dob'];
		$arizona_date_admission = $data['arizona_date_admission'];
		$arizona_assessment = $data['arizona_assessment'];
		$arizona_pcp = $data['arizona_pcp'];
		$arizona_address = $data['arizona_address'];
		$arizona_phone = $data['arizona_phone'];
		$arizona_food_allergies = $data['arizona_food_allergies'];
		$arizona_drugs_allergies = $data['arizona_drugs_allergies'];
		$arizona_level_care = $data['arizona_level_care'];
		$arizona_text_level_care = $data['arizona_text_level_care'];
		$arizona_weight = $data['arizona_weight'];
		$arizona_height = $data['arizona_height'];
		$arizona_hp = $data['arizona_hp'];
		$arizona_pulse = $data['arizona_pulse'];
		$arizona_resp = $data['arizona_resp'];
		$arizona_oxy = $data['arizona_oxy'];
		$arizona_temp = $data['arizona_temp'];
		$arizona_level_adl = $data['arizona_level_adl'];
		$arizona_text_level_adl = $data['arizona_text_level_adl'];
		$arizona_full_shower = $data['arizona_full_shower'];
		$arizona_text_full_shower = $data['arizona_text_full_shower'];
		$arizona_daily_bed = $data['arizona_daily_bed'];
		$arizona_text_daily_bed = $data['arizona_text_daily_bed'];
		$arizona_shampoo = $data['arizona_shampoo'];
		$arizona_text_shampoo = $data['arizona_text_shampoo'];
		$arizona_hy_dental = $data['arizona_hy_dental'];
		$arizona_text_hy_dental = $data['arizona_text_hy_dental'];
		$arizona_nail_clean = $data['arizona_nail_clean'];
		$arizona_nail_cut = $data['arizona_nail_cut'];
		$arizona_nail_paint = $data['arizona_nail_paint'];
		$arizona_text_dental = $data['arizona_text_dental'];
		$arizona_facial_plucking = $data['arizona_facial_plucking'];
		$arizona_facial_shaving = $data['arizona_facial_shaving'];
		$arizona_text_facial = $data['arizona_text_facial'];
		$arizona_level_toileting = $data['arizona_level_toileting'];
		$arizona_text_level_toileting = $data['arizona_text_level_toileting'];
		$arizona_device_toileting = $data['arizona_device_toileting'];
		$arizona_text_device_toileting = $data['arizona_text_device_toileting'];
		$arizona_bladder = $data['arizona_bladder'];
		$arizona_text_bladder = $data['arizona_text_bladder'];
		$arizona_garmet = $data['arizona_garmet'];
		$arizona_garmet_brief = $data['arizona_garmet_brief'];
		$arizona_garmet_tabbed = $data['arizona_garmet_tabbed'];
		$arizona_text_garmet = $data['arizona_text_garmet'];
		$arizona_bowel = $data['arizona_bowel'];
		$arizona_text_bowel = $data['arizona_text_bowel'];
		$arizona_checks = $data['arizona_checks'];
		$arizona_text_checks = $data['arizona_text_checks'];
		$arizona_type_diet = $data['arizona_type_diet'];
		$arizona_dhysphagia = $data['arizona_dhysphagia'];
		$arizona_mechanical = $data['arizona_mechanical'];
		$arizona_encourage = $data['arizona_encourage'];
		$arizona_day_monday = $data['arizona_day_monday'];
		$arizona_day_tuesday = $data['arizona_day_tuesday'];
		$arizona_day_wednesday = $data['arizona_day_wednesday'];
		$arizona_day_thursday = $data['arizona_day_thursday'];
		$arizona_day_friday = $data['arizona_day_friday'];
		$arizona_day_saturday = $data['arizona_day_saturday'];
		$arizona_day_sunday = $data['arizona_day_sunday'];
		$arizona_following_easily = $data['arizona_following_easily'];
		$arizona_following_thin = $data['arizona_following_thin'];
		$arizona_following_eczema = $data['arizona_following_eczema'];
		$arizona_following_psoriasis = $data['arizona_following_psoriasis'];
		$arizona_following_rosacea = $data['arizona_following_rosacea'];
		$arizona_text_following = $data['arizona_text_following'];
		$arizona_prescription = $data['arizona_prescription'];
		$arizona_glasses = $data['arizona_glasses'];
		$arizona_text_glasses = $data['arizona_text_glasses'];
		$arizona_hearing = $data['arizona_hearing'];
		$arizona_text_hearing = $data['arizona_text_hearing'];
		$arizona_ms_days = $data['arizona_ms_days'];
		$arizona_ms_ambulation = $data['arizona_ms_ambulation'];
		$arizona_ms_balance = $data['arizona_ms_balance'];
		$arizona_ms_streching = $data['arizona_ms_streching'];
		$arizona_ms_strenghtening = $data['arizona_ms_strenghtening'];
		$arizona_ms_other = $data['arizona_ms_other'];
		$arizona_cog_days = $data['arizona_cog_days'];
		$arizona_cog_photo = $data['arizona_cog_photo'];
		$arizona_cog_reminicsing = $data['arizona_cog_reminicsing'];
		$arizona_cog_craft = $data['arizona_cog_craft'];
		$arizona_cog_puzzles = $data['arizona_cog_puzzles'];
		$arizona_cog_music = $data['arizona_cog_music'];
		$arizona_cog_tv = $data['arizona_cog_tv'];
		$arizona_cog_affairs = $data['arizona_cog_affairs'];
		$arizona_cog_games = $data['arizona_cog_games'];
		$arizona_cog_other_one = $data['arizona_cog_other_one'];
		$arizona_cog_telephone = $data['arizona_cog_telephone'];
		$arizona_cog_reading = $data['arizona_cog_reading'];
		$query = "INSERT INTO form_arizona( arizona_ambulatory, arizona_behavorial, arizona_brising, arizona_cane, arizona_cog_bed, arizona_cog_dressing, arizona_cog_glasses, arizona_cog_hearing, arizona_cog_laundry, arizona_cog_other_two, arizona_cog_shoes, arizona_cog_writing, arizona_diagnoses, arizona_form_date, arizona_hours, arizona_hoyer, arizona_medication, arizona_physchological, arizona_planned, arizona_request, arizona_skincheck_coordinates, arizona_skincheck_date, arizona_skincheck_date_input, arizona_skincheck_details, arizona_skincheck_image, arizona_skincheckcode, arizona_skincheckcolor, arizona_skincheckmoisure, arizona_skinchecktemperature, arizona_skincheckturgor, arizona_skincheckurl, arizona_sugeries, arizona_text_cane, arizona_text_hoyer, arizona_text_walker, arizona_text_wheel, arizona_treatment, arizona_walker, arizona_wheel, arizona_resident_id, arizona_service_date, arizona_dob, arizona_date_admission, arizona_assessment, arizona_pcp, arizona_address, arizona_phone, arizona_food_allergies, arizona_drugs_allergies, arizona_level_care, arizona_text_level_care, arizona_weight, arizona_height, arizona_hp, arizona_pulse, arizona_resp, arizona_oxy, arizona_temp, arizona_level_adl, arizona_text_level_adl, arizona_full_shower, arizona_text_full_shower, arizona_daily_bed, arizona_text_daily_bed, arizona_shampoo, arizona_text_shampoo, arizona_hy_dental, arizona_text_hy_dental, arizona_nail_clean, arizona_nail_cut, arizona_nail_paint, arizona_text_dental, arizona_facial_plucking, arizona_facial_shaving, arizona_text_facial, arizona_level_toileting, arizona_text_level_toileting, arizona_device_toileting, arizona_text_device_toileting, arizona_bladder, arizona_text_bladder, arizona_garmet, arizona_garmet_brief, arizona_garmet_tabbed, arizona_text_garmet, arizona_bowel, arizona_text_bowel, arizona_checks, arizona_text_checks, arizona_type_diet, arizona_dhysphagia, arizona_mechanical, arizona_encourage, arizona_day_monday, arizona_day_tuesday, arizona_day_wednesday, arizona_day_thursday, arizona_day_friday, arizona_day_saturday, arizona_day_sunday, arizona_following_easily, arizona_following_thin, arizona_following_eczema, arizona_following_psoriasis, arizona_following_rosacea, arizona_text_following, arizona_prescription, arizona_glasses, arizona_text_glasses, arizona_hearing, arizona_text_hearing, arizona_ms_days, arizona_ms_ambulation, arizona_ms_balance, arizona_ms_streching, arizona_ms_strenghtening, arizona_ms_other, arizona_cog_days, arizona_cog_photo, arizona_cog_reminicsing, arizona_cog_craft, arizona_cog_puzzles, arizona_cog_music, arizona_cog_tv, arizona_cog_affairs, arizona_cog_games, arizona_cog_other_one, arizona_cog_telephone, arizona_cog_reading) VALUES ( '$arizona_ambulatory', '$arizona_behavorial', '$arizona_brising', '$arizona_cane', '$arizona_cog_bed', '$arizona_cog_dressing', '$arizona_cog_glasses', '$arizona_cog_hearing', '$arizona_cog_laundry', '$arizona_cog_other_two', '$arizona_cog_shoes', '$arizona_cog_writing', '$arizona_diagnoses', '$arizona_form_date', '$arizona_hours', '$arizona_hoyer', '$arizona_medication', '$arizona_physchological', '$arizona_planned', '$arizona_request', '$arizona_skincheck_coordinates', '$arizona_skincheck_date', '$arizona_skincheck_date_input', '$arizona_skincheck_details', '$arizona_skincheck_image', '$arizona_skincheckcode', '$arizona_skincheckcolor', '$arizona_skincheckmoisure', '$arizona_skinchecktemperature', '$arizona_skincheckturgor', '$arizona_skincheckurl', '$arizona_sugeries', '$arizona_text_cane', '$arizona_text_hoyer', '$arizona_text_walker', '$arizona_text_wheel', '$arizona_treatment', '$arizona_walker', '$arizona_wheel', '$arizona_resident_id', '$arizona_service_date', '$arizona_dob', '$arizona_date_admission', '$arizona_assessment', '$arizona_pcp', '$arizona_address', '$arizona_phone', '$arizona_food_allergies', '$arizona_drugs_allergies', '$arizona_level_care', '$arizona_text_level_care', '$arizona_weight', '$arizona_height', '$arizona_hp', '$arizona_pulse', '$arizona_resp', '$arizona_oxy', '$arizona_temp', '$arizona_level_adl', '$arizona_text_level_adl', '$arizona_full_shower', '$arizona_text_full_shower', '$arizona_daily_bed', '$arizona_text_daily_bed', '$arizona_shampoo', '$arizona_text_shampoo', '$arizona_hy_dental', '$arizona_text_hy_dental', '$arizona_nail_clean', '$arizona_nail_cut', '$arizona_nail_paint', '$arizona_text_dental', '$arizona_facial_plucking', '$arizona_facial_shaving', '$arizona_text_facial', '$arizona_level_toileting', '$arizona_text_level_toileting', '$arizona_device_toileting', '$arizona_text_device_toileting', '$arizona_bladder', '$arizona_text_bladder', '$arizona_garmet', '$arizona_garmet_brief', '$arizona_garmet_tabbed', '$arizona_text_garmet', '$arizona_bowel', '$arizona_text_bowel', '$arizona_checks', '$arizona_text_checks', '$arizona_type_diet', '$arizona_dhysphagia', '$arizona_mechanical', '$arizona_encourage', '$arizona_day_monday', '$arizona_day_tuesday', '$arizona_day_wednesday', '$arizona_day_thursday', '$arizona_day_friday', '$arizona_day_saturday', '$arizona_day_sunday', '$arizona_following_easily', '$arizona_following_thin', '$arizona_following_eczema', '$arizona_following_psoriasis', '$arizona_following_rosacea', '$arizona_text_following', '$arizona_prescription', '$arizona_glasses', '$arizona_text_glasses', '$arizona_hearing', '$arizona_text_hearing', '$arizona_ms_days', '$arizona_ms_ambulation', '$arizona_ms_balance', '$arizona_ms_streching', '$arizona_ms_strenghtening', '$arizona_ms_other', '$arizona_cog_days', '$arizona_cog_photo', '$arizona_cog_reminicsing', '$arizona_cog_craft', '$arizona_cog_puzzles', '$arizona_cog_music', '$arizona_cog_tv', '$arizona_cog_affairs', '$arizona_cog_games', '$arizona_cog_other_one', '$arizona_cog_telephone', '$arizona_cog_reading')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un formarizona  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$arizona_ambulatory = $data['arizona_ambulatory'];
		$arizona_behavorial = $data['arizona_behavorial'];
		$arizona_brising = $data['arizona_brising'];
		$arizona_cane = $data['arizona_cane'];
		$arizona_cog_bed = $data['arizona_cog_bed'];
		$arizona_cog_dressing = $data['arizona_cog_dressing'];
		$arizona_cog_glasses = $data['arizona_cog_glasses'];
		$arizona_cog_hearing = $data['arizona_cog_hearing'];
		$arizona_cog_laundry = $data['arizona_cog_laundry'];
		$arizona_cog_other_two = $data['arizona_cog_other_two'];
		$arizona_cog_shoes = $data['arizona_cog_shoes'];
		$arizona_cog_writing = $data['arizona_cog_writing'];
		$arizona_diagnoses = $data['arizona_diagnoses'];
		$arizona_form_date = $data['arizona_form_date'];
		$arizona_hours = $data['arizona_hours'];
		$arizona_hoyer = $data['arizona_hoyer'];
		$arizona_medication = $data['arizona_medication'];
		$arizona_physchological = $data['arizona_physchological'];
		$arizona_planned = $data['arizona_planned'];
		$arizona_request = $data['arizona_request'];
		$arizona_skincheck_coordinates = $data['arizona_skincheck_coordinates'];
		$arizona_skincheck_date = $data['arizona_skincheck_date'];
		$arizona_skincheck_date_input = $data['arizona_skincheck_date_input'];
		$arizona_skincheck_details = $data['arizona_skincheck_details'];
		$arizona_skincheck_image = $data['arizona_skincheck_image'];
		$arizona_skincheckcode = $data['arizona_skincheckcode'];
		$arizona_skincheckcolor = $data['arizona_skincheckcolor'];
		$arizona_skincheckmoisure = $data['arizona_skincheckmoisure'];
		$arizona_skinchecktemperature = $data['arizona_skinchecktemperature'];
		$arizona_skincheckturgor = $data['arizona_skincheckturgor'];
		$arizona_skincheckurl = $data['arizona_skincheckurl'];
		$arizona_sugeries = $data['arizona_sugeries'];
		$arizona_text_cane = $data['arizona_text_cane'];
		$arizona_text_hoyer = $data['arizona_text_hoyer'];
		$arizona_text_walker = $data['arizona_text_walker'];
		$arizona_text_wheel = $data['arizona_text_wheel'];
		$arizona_treatment = $data['arizona_treatment'];
		$arizona_walker = $data['arizona_walker'];
		$arizona_wheel = $data['arizona_wheel'];
		$arizona_resident_id = $data['arizona_resident_id'];
		$arizona_service_date = $data['arizona_service_date'];
		$arizona_dob = $data['arizona_dob'];
		$arizona_date_admission = $data['arizona_date_admission'];
		$arizona_assessment = $data['arizona_assessment'];
		$arizona_pcp = $data['arizona_pcp'];
		$arizona_address = $data['arizona_address'];
		$arizona_phone = $data['arizona_phone'];
		$arizona_food_allergies = $data['arizona_food_allergies'];
		$arizona_drugs_allergies = $data['arizona_drugs_allergies'];
		$arizona_level_care = $data['arizona_level_care'];
		$arizona_text_level_care = $data['arizona_text_level_care'];
		$arizona_weight = $data['arizona_weight'];
		$arizona_height = $data['arizona_height'];
		$arizona_hp = $data['arizona_hp'];
		$arizona_pulse = $data['arizona_pulse'];
		$arizona_resp = $data['arizona_resp'];
		$arizona_oxy = $data['arizona_oxy'];
		$arizona_temp = $data['arizona_temp'];
		$arizona_level_adl = $data['arizona_level_adl'];
		$arizona_text_level_adl = $data['arizona_text_level_adl'];
		$arizona_full_shower = $data['arizona_full_shower'];
		$arizona_text_full_shower = $data['arizona_text_full_shower'];
		$arizona_daily_bed = $data['arizona_daily_bed'];
		$arizona_text_daily_bed = $data['arizona_text_daily_bed'];
		$arizona_shampoo = $data['arizona_shampoo'];
		$arizona_text_shampoo = $data['arizona_text_shampoo'];
		$arizona_hy_dental = $data['arizona_hy_dental'];
		$arizona_text_hy_dental = $data['arizona_text_hy_dental'];
		$arizona_nail_clean = $data['arizona_nail_clean'];
		$arizona_nail_cut = $data['arizona_nail_cut'];
		$arizona_nail_paint = $data['arizona_nail_paint'];
		$arizona_text_dental = $data['arizona_text_dental'];
		$arizona_facial_plucking = $data['arizona_facial_plucking'];
		$arizona_facial_shaving = $data['arizona_facial_shaving'];
		$arizona_text_facial = $data['arizona_text_facial'];
		$arizona_level_toileting = $data['arizona_level_toileting'];
		$arizona_text_level_toileting = $data['arizona_text_level_toileting'];
		$arizona_device_toileting = $data['arizona_device_toileting'];
		$arizona_text_device_toileting = $data['arizona_text_device_toileting'];
		$arizona_bladder = $data['arizona_bladder'];
		$arizona_text_bladder = $data['arizona_text_bladder'];
		$arizona_garmet = $data['arizona_garmet'];
		$arizona_garmet_brief = $data['arizona_garmet_brief'];
		$arizona_garmet_tabbed = $data['arizona_garmet_tabbed'];
		$arizona_text_garmet = $data['arizona_text_garmet'];
		$arizona_bowel = $data['arizona_bowel'];
		$arizona_text_bowel = $data['arizona_text_bowel'];
		$arizona_checks = $data['arizona_checks'];
		$arizona_text_checks = $data['arizona_text_checks'];
		$arizona_type_diet = $data['arizona_type_diet'];
		$arizona_dhysphagia = $data['arizona_dhysphagia'];
		$arizona_mechanical = $data['arizona_mechanical'];
		$arizona_encourage = $data['arizona_encourage'];
		$arizona_day_monday = $data['arizona_day_monday'];
		$arizona_day_tuesday = $data['arizona_day_tuesday'];
		$arizona_day_wednesday = $data['arizona_day_wednesday'];
		$arizona_day_thursday = $data['arizona_day_thursday'];
		$arizona_day_friday = $data['arizona_day_friday'];
		$arizona_day_saturday = $data['arizona_day_saturday'];
		$arizona_day_sunday = $data['arizona_day_sunday'];
		$arizona_following_easily = $data['arizona_following_easily'];
		$arizona_following_thin = $data['arizona_following_thin'];
		$arizona_following_eczema = $data['arizona_following_eczema'];
		$arizona_following_psoriasis = $data['arizona_following_psoriasis'];
		$arizona_following_rosacea = $data['arizona_following_rosacea'];
		$arizona_text_following = $data['arizona_text_following'];
		$arizona_prescription = $data['arizona_prescription'];
		$arizona_glasses = $data['arizona_glasses'];
		$arizona_text_glasses = $data['arizona_text_glasses'];
		$arizona_hearing = $data['arizona_hearing'];
		$arizona_text_hearing = $data['arizona_text_hearing'];
		$arizona_ms_days = $data['arizona_ms_days'];
		$arizona_ms_ambulation = $data['arizona_ms_ambulation'];
		$arizona_ms_balance = $data['arizona_ms_balance'];
		$arizona_ms_streching = $data['arizona_ms_streching'];
		$arizona_ms_strenghtening = $data['arizona_ms_strenghtening'];
		$arizona_ms_other = $data['arizona_ms_other'];
		$arizona_cog_days = $data['arizona_cog_days'];
		$arizona_cog_photo = $data['arizona_cog_photo'];
		$arizona_cog_reminicsing = $data['arizona_cog_reminicsing'];
		$arizona_cog_craft = $data['arizona_cog_craft'];
		$arizona_cog_puzzles = $data['arizona_cog_puzzles'];
		$arizona_cog_music = $data['arizona_cog_music'];
		$arizona_cog_tv = $data['arizona_cog_tv'];
		$arizona_cog_affairs = $data['arizona_cog_affairs'];
		$arizona_cog_games = $data['arizona_cog_games'];
		$arizona_cog_other_one = $data['arizona_cog_other_one'];
		$arizona_cog_telephone = $data['arizona_cog_telephone'];
		$arizona_cog_reading = $data['arizona_cog_reading'];
		$query = "UPDATE form_arizona SET  arizona_ambulatory = '$arizona_ambulatory', arizona_behavorial = '$arizona_behavorial', arizona_brising = '$arizona_brising', arizona_cane = '$arizona_cane', arizona_cog_bed = '$arizona_cog_bed', arizona_cog_dressing = '$arizona_cog_dressing', arizona_cog_glasses = '$arizona_cog_glasses', arizona_cog_hearing = '$arizona_cog_hearing', arizona_cog_laundry = '$arizona_cog_laundry', arizona_cog_other_two = '$arizona_cog_other_two', arizona_cog_shoes = '$arizona_cog_shoes', arizona_cog_writing = '$arizona_cog_writing', arizona_diagnoses = '$arizona_diagnoses', arizona_form_date = '$arizona_form_date', arizona_hours = '$arizona_hours', arizona_hoyer = '$arizona_hoyer', arizona_medication = '$arizona_medication', arizona_physchological = '$arizona_physchological', arizona_planned = '$arizona_planned', arizona_request = '$arizona_request', arizona_skincheck_coordinates = '$arizona_skincheck_coordinates', arizona_skincheck_date = '$arizona_skincheck_date', arizona_skincheck_date_input = '$arizona_skincheck_date_input', arizona_skincheck_details = '$arizona_skincheck_details', arizona_skincheck_image = '$arizona_skincheck_image', arizona_skincheckcode = '$arizona_skincheckcode', arizona_skincheckcolor = '$arizona_skincheckcolor', arizona_skincheckmoisure = '$arizona_skincheckmoisure', arizona_skinchecktemperature = '$arizona_skinchecktemperature', arizona_skincheckturgor = '$arizona_skincheckturgor', arizona_skincheckurl = '$arizona_skincheckurl', arizona_sugeries = '$arizona_sugeries', arizona_text_cane = '$arizona_text_cane', arizona_text_hoyer = '$arizona_text_hoyer', arizona_text_walker = '$arizona_text_walker', arizona_text_wheel = '$arizona_text_wheel', arizona_treatment = '$arizona_treatment', arizona_walker = '$arizona_walker', arizona_wheel = '$arizona_wheel', arizona_resident_id = '$arizona_resident_id', arizona_service_date = '$arizona_service_date', arizona_dob = '$arizona_dob', arizona_date_admission = '$arizona_date_admission', arizona_assessment = '$arizona_assessment', arizona_pcp = '$arizona_pcp', arizona_address = '$arizona_address', arizona_phone = '$arizona_phone', arizona_food_allergies = '$arizona_food_allergies', arizona_drugs_allergies = '$arizona_drugs_allergies', arizona_level_care = '$arizona_level_care', arizona_text_level_care = '$arizona_text_level_care', arizona_weight = '$arizona_weight', arizona_height = '$arizona_height', arizona_hp = '$arizona_hp', arizona_pulse = '$arizona_pulse', arizona_resp = '$arizona_resp', arizona_oxy = '$arizona_oxy', arizona_temp = '$arizona_temp', arizona_level_adl = '$arizona_level_adl', arizona_text_level_adl = '$arizona_text_level_adl', arizona_full_shower = '$arizona_full_shower', arizona_text_full_shower = '$arizona_text_full_shower', arizona_daily_bed = '$arizona_daily_bed', arizona_text_daily_bed = '$arizona_text_daily_bed', arizona_shampoo = '$arizona_shampoo', arizona_text_shampoo = '$arizona_text_shampoo', arizona_hy_dental = '$arizona_hy_dental', arizona_text_hy_dental = '$arizona_text_hy_dental', arizona_nail_clean = '$arizona_nail_clean', arizona_nail_cut = '$arizona_nail_cut', arizona_nail_paint = '$arizona_nail_paint', arizona_text_dental = '$arizona_text_dental', arizona_facial_plucking = '$arizona_facial_plucking', arizona_facial_shaving = '$arizona_facial_shaving', arizona_text_facial = '$arizona_text_facial', arizona_level_toileting = '$arizona_level_toileting', arizona_text_level_toileting = '$arizona_text_level_toileting', arizona_device_toileting = '$arizona_device_toileting', arizona_text_device_toileting = '$arizona_text_device_toileting', arizona_bladder = '$arizona_bladder', arizona_text_bladder = '$arizona_text_bladder', arizona_garmet = '$arizona_garmet', arizona_garmet_brief = '$arizona_garmet_brief', arizona_garmet_tabbed = '$arizona_garmet_tabbed', arizona_text_garmet = '$arizona_text_garmet', arizona_bowel = '$arizona_bowel', arizona_text_bowel = '$arizona_text_bowel', arizona_checks = '$arizona_checks', arizona_text_checks = '$arizona_text_checks', arizona_type_diet = '$arizona_type_diet', arizona_dhysphagia = '$arizona_dhysphagia', arizona_mechanical = '$arizona_mechanical', arizona_encourage = '$arizona_encourage', arizona_day_monday = '$arizona_day_monday', arizona_day_tuesday = '$arizona_day_tuesday', arizona_day_wednesday = '$arizona_day_wednesday', arizona_day_thursday = '$arizona_day_thursday', arizona_day_friday = '$arizona_day_friday', arizona_day_saturday = '$arizona_day_saturday', arizona_day_sunday = '$arizona_day_sunday', arizona_following_easily = '$arizona_following_easily', arizona_following_thin = '$arizona_following_thin', arizona_following_eczema = '$arizona_following_eczema', arizona_following_psoriasis = '$arizona_following_psoriasis', arizona_following_rosacea = '$arizona_following_rosacea', arizona_text_following = '$arizona_text_following', arizona_prescription = '$arizona_prescription', arizona_glasses = '$arizona_glasses', arizona_text_glasses = '$arizona_text_glasses', arizona_hearing = '$arizona_hearing', arizona_text_hearing = '$arizona_text_hearing', arizona_ms_days = '$arizona_ms_days', arizona_ms_ambulation = '$arizona_ms_ambulation', arizona_ms_balance = '$arizona_ms_balance', arizona_ms_streching = '$arizona_ms_streching', arizona_ms_strenghtening = '$arizona_ms_strenghtening', arizona_ms_other = '$arizona_ms_other', arizona_cog_days = '$arizona_cog_days', arizona_cog_photo = '$arizona_cog_photo', arizona_cog_reminicsing = '$arizona_cog_reminicsing', arizona_cog_craft = '$arizona_cog_craft', arizona_cog_puzzles = '$arizona_cog_puzzles', arizona_cog_music = '$arizona_cog_music', arizona_cog_tv = '$arizona_cog_tv', arizona_cog_affairs = '$arizona_cog_affairs', arizona_cog_games = '$arizona_cog_games', arizona_cog_other_one = '$arizona_cog_other_one', arizona_cog_telephone = '$arizona_cog_telephone', arizona_cog_reading = '$arizona_cog_reading' WHERE arizona_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}