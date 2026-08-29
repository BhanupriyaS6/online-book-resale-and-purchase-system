<?php
// ============================================================
// city_state_map.php — India City → State → Country Mapping
// BookResale Project
//
// Usage:
//   $result = getCityStateCountry("Bengaluru");
//   // → ['state' => 'Karnataka', 'country' => 'India']
//
//   $result = getCityStateCountry("mysuru");   // case-insensitive
//   // → ['state' => 'Karnataka', 'country' => 'India']
//
//   $result = getCityStateCountry("UnknownCity");
//   // → null
//
//   $cities = getAllCityNames();
//   // → ['Agartala', 'Agra', 'Ahmedabad', ...]
// ============================================================

/**
 * Master city → [state, country] mapping for India.
 * Keys are lowercase city names for case-insensitive lookup.
 * Values are [state_name, country_name].
 */
function _getCityStateData(): array {
    static $data = null;
    if ($data !== null) return $data;

    $raw = [
        // ===== Andhra Pradesh =====
        'Visakhapatnam'  => ['Andhra Pradesh', 'India'],
        'Vijayawada'     => ['Andhra Pradesh', 'India'],
        'Guntur'         => ['Andhra Pradesh', 'India'],
        'Nellore'        => ['Andhra Pradesh', 'India'],
        'Kurnool'        => ['Andhra Pradesh', 'India'],
        'Rajahmundry'    => ['Andhra Pradesh', 'India'],
        'Kakinada'       => ['Andhra Pradesh', 'India'],
        'Tirupati'       => ['Andhra Pradesh', 'India'],
        'Anantapur'      => ['Andhra Pradesh', 'India'],
        'Kadapa'         => ['Andhra Pradesh', 'India'],
        'Eluru'          => ['Andhra Pradesh', 'India'],
        'Ongole'         => ['Andhra Pradesh', 'India'],
        'Nandyal'        => ['Andhra Pradesh', 'India'],
        'Vizianagaram'   => ['Andhra Pradesh', 'India'],
        'Proddatur'      => ['Andhra Pradesh', 'India'],
        'Chittoor'       => ['Andhra Pradesh', 'India'],
        'Hindupur'       => ['Andhra Pradesh', 'India'],
        'Bhimavaram'     => ['Andhra Pradesh', 'India'],
        'Machilipatnam'  => ['Andhra Pradesh', 'India'],
        'Adoni'          => ['Andhra Pradesh', 'India'],
        'Tenali'         => ['Andhra Pradesh', 'India'],
        'Amaravati'      => ['Andhra Pradesh', 'India'],
        'Srikakulam'     => ['Andhra Pradesh', 'India'],
        'Narasaraopet'   => ['Andhra Pradesh', 'India'],

        // ===== Arunachal Pradesh =====
        'Itanagar'       => ['Arunachal Pradesh', 'India'],
        'Naharlagun'     => ['Arunachal Pradesh', 'India'],
        'Pasighat'       => ['Arunachal Pradesh', 'India'],
        'Tawang'         => ['Arunachal Pradesh', 'India'],
        'Ziro'           => ['Arunachal Pradesh', 'India'],
        'Bomdila'        => ['Arunachal Pradesh', 'India'],
        'Along'          => ['Arunachal Pradesh', 'India'],
        'Tezu'           => ['Arunachal Pradesh', 'India'],
        'Khonsa'         => ['Arunachal Pradesh', 'India'],
        'Roing'          => ['Arunachal Pradesh', 'India'],

        // ===== Assam =====
        'Guwahati'          => ['Assam', 'India'],
        'Dibrugarh'         => ['Assam', 'India'],
        'Silchar'           => ['Assam', 'India'],
        'Jorhat'            => ['Assam', 'India'],
        'Nagaon'            => ['Assam', 'India'],
        'Tinsukia'          => ['Assam', 'India'],
        'Tezpur'            => ['Assam', 'India'],
        'Bongaigaon'        => ['Assam', 'India'],
        'Dhubri'            => ['Assam', 'India'],
        'Diphu'             => ['Assam', 'India'],
        'North Lakhimpur'   => ['Assam', 'India'],
        'Sivasagar'         => ['Assam', 'India'],
        'Goalpara'          => ['Assam', 'India'],
        'Barpeta'           => ['Assam', 'India'],
        'Karimganj'         => ['Assam', 'India'],

        // ===== Bihar =====
        'Patna'        => ['Bihar', 'India'],
        'Gaya'         => ['Bihar', 'India'],
        'Bhagalpur'    => ['Bihar', 'India'],
        'Muzaffarpur'  => ['Bihar', 'India'],
        'Purnia'       => ['Bihar', 'India'],
        'Darbhanga'    => ['Bihar', 'India'],
        'Bihar Sharif' => ['Bihar', 'India'],
        'Ara'          => ['Bihar', 'India'],
        'Begusarai'    => ['Bihar', 'India'],
        'Katihar'      => ['Bihar', 'India'],
        'Munger'       => ['Bihar', 'India'],
        'Chapra'       => ['Bihar', 'India'],
        'Saharsa'      => ['Bihar', 'India'],
        'Motihari'     => ['Bihar', 'India'],
        'Sasaram'      => ['Bihar', 'India'],
        'Hajipur'      => ['Bihar', 'India'],
        'Dehri'        => ['Bihar', 'India'],
        'Siwan'        => ['Bihar', 'India'],
        'Buxar'        => ['Bihar', 'India'],
        'Sitamarhi'    => ['Bihar', 'India'],
        'Jehanabad'    => ['Bihar', 'India'],
        'Nawada'       => ['Bihar', 'India'],
        'Supaul'       => ['Bihar', 'India'],
        'Kishanganj'   => ['Bihar', 'India'],

        // ===== Chhattisgarh =====
        'Raipur'        => ['Chhattisgarh', 'India'],
        'Bhilai'        => ['Chhattisgarh', 'India'],
        'Durg'          => ['Chhattisgarh', 'India'],
        'Bilaspur'      => ['Chhattisgarh', 'India'],
        'Korba'         => ['Chhattisgarh', 'India'],
        'Rajnandgaon'   => ['Chhattisgarh', 'India'],
        'Jagdalpur'     => ['Chhattisgarh', 'India'],
        'Raigarh'       => ['Chhattisgarh', 'India'],
        'Ambikapur'     => ['Chhattisgarh', 'India'],
        'Mahasamund'    => ['Chhattisgarh', 'India'],
        'Dhamtari'      => ['Chhattisgarh', 'India'],

        // ===== Goa =====
        'Panaji'         => ['Goa', 'India'],
        'Margao'         => ['Goa', 'India'],
        'Vasco da Gama'  => ['Goa', 'India'],
        'Mapusa'         => ['Goa', 'India'],
        'Ponda'          => ['Goa', 'India'],
        'Bicholim'       => ['Goa', 'India'],
        'Calangute'      => ['Goa', 'India'],
        'Candolim'       => ['Goa', 'India'],
        'Colva'          => ['Goa', 'India'],
        'Anjuna'         => ['Goa', 'India'],
        'Baga'           => ['Goa', 'India'],

        // ===== Gujarat =====
        'Ahmedabad'      => ['Gujarat', 'India'],
        'Surat'          => ['Gujarat', 'India'],
        'Vadodara'       => ['Gujarat', 'India'],
        'Rajkot'         => ['Gujarat', 'India'],
        'Bhavnagar'      => ['Gujarat', 'India'],
        'Jamnagar'       => ['Gujarat', 'India'],
        'Junagadh'       => ['Gujarat', 'India'],
        'Gandhinagar'    => ['Gujarat', 'India'],
        'Gandhi Nagar'   => ['Gujarat', 'India'],
        'Anand'          => ['Gujarat', 'India'],
        'Navsari'        => ['Gujarat', 'India'],
        'Morbi'          => ['Gujarat', 'India'],
        'Nadiad'         => ['Gujarat', 'India'],
        'Surendranagar'  => ['Gujarat', 'India'],
        'Bharuch'        => ['Gujarat', 'India'],
        'Mehsana'        => ['Gujarat', 'India'],
        'Bhuj'           => ['Gujarat', 'India'],
        'Porbandar'      => ['Gujarat', 'India'],
        'Palanpur'       => ['Gujarat', 'India'],
        'Valsad'         => ['Gujarat', 'India'],
        'Amreli'         => ['Gujarat', 'India'],
        'Botad'          => ['Gujarat', 'India'],
        'Godhra'         => ['Gujarat', 'India'],
        'Dahod'          => ['Gujarat', 'India'],
        'Veraval'        => ['Gujarat', 'India'],
        'Gandhidham'     => ['Gujarat', 'India'],
        'Dwarka'         => ['Gujarat', 'India'],
        'Somnath'        => ['Gujarat', 'India'],
        'Ankleshwar'     => ['Gujarat', 'India'],

        // ===== Haryana =====
        'Faridabad'      => ['Haryana', 'India'],
        'Gurgaon'        => ['Haryana', 'India'],
        'Gurugram'       => ['Haryana', 'India'],
        'Panipat'        => ['Haryana', 'India'],
        'Ambala'         => ['Haryana', 'India'],
        'Yamunanagar'    => ['Haryana', 'India'],
        'Rohtak'         => ['Haryana', 'India'],
        'Hisar'          => ['Haryana', 'India'],
        'Karnal'         => ['Haryana', 'India'],
        'Sonipat'        => ['Haryana', 'India'],
        'Panchkula'      => ['Haryana', 'India'],
        'Bhiwani'        => ['Haryana', 'India'],
        'Sirsa'          => ['Haryana', 'India'],
        'Bahadurgarh'    => ['Haryana', 'India'],
        'Jind'           => ['Haryana', 'India'],
        'Thanesar'       => ['Haryana', 'India'],
        'Kaithal'        => ['Haryana', 'India'],
        'Rewari'         => ['Haryana', 'India'],
        'Palwal'         => ['Haryana', 'India'],
        'Narnaul'        => ['Haryana', 'India'],

        // ===== Himachal Pradesh =====
        'Shimla'      => ['Himachal Pradesh', 'India'],
        'Dharamsala'  => ['Himachal Pradesh', 'India'],
        'Solan'       => ['Himachal Pradesh', 'India'],
        'Mandi'       => ['Himachal Pradesh', 'India'],
        'Palampur'    => ['Himachal Pradesh', 'India'],
        'Baddi'       => ['Himachal Pradesh', 'India'],
        'Nahan'       => ['Himachal Pradesh', 'India'],
        'Kullu'       => ['Himachal Pradesh', 'India'],
        'Manali'      => ['Himachal Pradesh', 'India'],
        'Kangra'      => ['Himachal Pradesh', 'India'],

        // ===== Jharkhand =====
        'Ranchi'       => ['Jharkhand', 'India'],
        'Jamshedpur'   => ['Jharkhand', 'India'],
        'Dhanbad'      => ['Jharkhand', 'India'],
        'Bokaro'       => ['Jharkhand', 'India'],
        'Deoghar'      => ['Jharkhand', 'India'],
        'Hazaribagh'   => ['Jharkhand', 'India'],
        'Giridih'      => ['Jharkhand', 'India'],
        'Dumka'        => ['Jharkhand', 'India'],

        // ===== Karnataka =====
        'Bangalore'         => ['Karnataka', 'India'],
        'Bengaluru'         => ['Karnataka', 'India'],
        'Mysore'            => ['Karnataka', 'India'],
        'Mysuru'            => ['Karnataka', 'India'],
        'Hubli'             => ['Karnataka', 'India'],
        'Hubballi'          => ['Karnataka', 'India'],
        'Hubli-Dharwad'     => ['Karnataka', 'India'],
        'Mangalore'         => ['Karnataka', 'India'],
        'Mangaluru'         => ['Karnataka', 'India'],
        'Belagavi'          => ['Karnataka', 'India'],
        'Belgaum'           => ['Karnataka', 'India'],
        'Kalaburagi'        => ['Karnataka', 'India'],
        'Gulbarga'          => ['Karnataka', 'India'],
        'Davanagere'        => ['Karnataka', 'India'],
        'Bellary'           => ['Karnataka', 'India'],
        'Ballari'           => ['Karnataka', 'India'],
        'Bijapur'           => ['Karnataka', 'India'],
        'Vijayapura'        => ['Karnataka', 'India'],
        'Shivamogga'        => ['Karnataka', 'India'],
        'Shimoga'           => ['Karnataka', 'India'],
        'Tumkur'            => ['Karnataka', 'India'],
        'Tumakuru'          => ['Karnataka', 'India'],
        'Raichur'           => ['Karnataka', 'India'],
        'Bidar'             => ['Karnataka', 'India'],
        'Hospet'            => ['Karnataka', 'India'],
        'Gadag'             => ['Karnataka', 'India'],
        'Udupi'             => ['Karnataka', 'India'],
        'Dharwad'           => ['Karnataka', 'India'],
        'Chitradurga'       => ['Karnataka', 'India'],
        'Hassan'            => ['Karnataka', 'India'],
        'Mandya'            => ['Karnataka', 'India'],
        'Chikkamagaluru'    => ['Karnataka', 'India'],
        'Chikmagalur'       => ['Karnataka', 'India'],
        'Kolar'             => ['Karnataka', 'India'],
        'Bagalkot'          => ['Karnataka', 'India'],
        'Haveri'            => ['Karnataka', 'India'],
        'Koppal'            => ['Karnataka', 'India'],
        'Yadgir'            => ['Karnataka', 'India'],
        'Chamarajanagar'    => ['Karnataka', 'India'],
        'Madikeri'          => ['Karnataka', 'India'],
        'Robertsonpet'      => ['Karnataka', 'India'],
        'Gangavathi'        => ['Karnataka', 'India'],
        'Gokak'             => ['Karnataka', 'India'],
        'Ranibennur'        => ['Karnataka', 'India'],
        'Arsikere'          => ['Karnataka', 'India'],
        'Tiptur'            => ['Karnataka', 'India'],
        'Channapatna'       => ['Karnataka', 'India'],
        'Ramanagara'        => ['Karnataka', 'India'],
        'Sakleshpur'        => ['Karnataka', 'India'],
        'Puttur'            => ['Karnataka', 'India'],
        'Kundapur'          => ['Karnataka', 'India'],
        'Bhatkal'           => ['Karnataka', 'India'],
        'Karwar'            => ['Karnataka', 'India'],
        'Sirsi'             => ['Karnataka', 'India'],

        // ===== Kerala =====
        'Thiruvananthapuram' => ['Kerala', 'India'],
        'Trivandrum'         => ['Kerala', 'India'],
        'Kochi'              => ['Kerala', 'India'],
        'Cochin'             => ['Kerala', 'India'],
        'Kozhikode'          => ['Kerala', 'India'],
        'Calicut'            => ['Kerala', 'India'],
        'Thrissur'           => ['Kerala', 'India'],
        'Trichur'            => ['Kerala', 'India'],
        'Kannur'             => ['Kerala', 'India'],
        'Cannanore'          => ['Kerala', 'India'],
        'Kollam'             => ['Kerala', 'India'],
        'Quilon'             => ['Kerala', 'India'],
        'Alappuzha'          => ['Kerala', 'India'],
        'Alleppey'           => ['Kerala', 'India'],
        'Palakkad'           => ['Kerala', 'India'],
        'Palghat'            => ['Kerala', 'India'],
        'Malappuram'         => ['Kerala', 'India'],
        'Ernakulam'          => ['Kerala', 'India'],
        'Kottayam'           => ['Kerala', 'India'],
        'Kasaragod'          => ['Kerala', 'India'],
        'Kasargod'           => ['Kerala', 'India'],
        'Wayanad'            => ['Kerala', 'India'],
        'Pathanamthitta'     => ['Kerala', 'India'],
        'Tirur'              => ['Kerala', 'India'],
        'Thalassery'         => ['Kerala', 'India'],
        'Guruvayur'          => ['Kerala', 'India'],
        'Kayamkulam'         => ['Kerala', 'India'],
        'Ponnani'            => ['Kerala', 'India'],
        'Chalakudy'          => ['Kerala', 'India'],
        'Manjeri'            => ['Kerala', 'India'],
        'Tiruvalla'          => ['Kerala', 'India'],
        'Changanassery'      => ['Kerala', 'India'],
        'Kanhangad'          => ['Kerala', 'India'],
        'Vadakara'           => ['Kerala', 'India'],
        'Perinthalmanna'     => ['Kerala', 'India'],

        // ===== Madhya Pradesh =====
        'Bhopal'        => ['Madhya Pradesh', 'India'],
        'Indore'        => ['Madhya Pradesh', 'India'],
        'Jabalpur'      => ['Madhya Pradesh', 'India'],
        'Gwalior'       => ['Madhya Pradesh', 'India'],
        'Ujjain'        => ['Madhya Pradesh', 'India'],
        'Sagar'         => ['Madhya Pradesh', 'India'],
        'Dewas'         => ['Madhya Pradesh', 'India'],
        'Satna'         => ['Madhya Pradesh', 'India'],
        'Ratlam'        => ['Madhya Pradesh', 'India'],
        'Rewa'          => ['Madhya Pradesh', 'India'],
        'Katni'         => ['Madhya Pradesh', 'India'],
        'Singrauli'     => ['Madhya Pradesh', 'India'],
        'Burhanpur'     => ['Madhya Pradesh', 'India'],
        'Khandwa'       => ['Madhya Pradesh', 'India'],
        'Chhindwara'    => ['Madhya Pradesh', 'India'],
        'Guna'          => ['Madhya Pradesh', 'India'],
        'Shivpuri'      => ['Madhya Pradesh', 'India'],
        'Vidisha'       => ['Madhya Pradesh', 'India'],
        'Chhatarpur'    => ['Madhya Pradesh', 'India'],
        'Damoh'         => ['Madhya Pradesh', 'India'],
        'Mandsaur'      => ['Madhya Pradesh', 'India'],
        'Khargone'      => ['Madhya Pradesh', 'India'],
        'Neemuch'       => ['Madhya Pradesh', 'India'],
        'Itarsi'        => ['Madhya Pradesh', 'India'],
        'Narmadapuram'  => ['Madhya Pradesh', 'India'],
        'Morena'        => ['Madhya Pradesh', 'India'],
        'Betul'         => ['Madhya Pradesh', 'India'],
        'Dhar'          => ['Madhya Pradesh', 'India'],
        'Balaghat'      => ['Madhya Pradesh', 'India'],

        // ===== Maharashtra =====
        'Mumbai'           => ['Maharashtra', 'India'],
        'Pune'             => ['Maharashtra', 'India'],
        'Nagpur'           => ['Maharashtra', 'India'],
        'Thane'            => ['Maharashtra', 'India'],
        'Nashik'           => ['Maharashtra', 'India'],
        'Aurangabad'       => ['Maharashtra', 'India'],
        'Solapur'          => ['Maharashtra', 'India'],
        'Kalyan'           => ['Maharashtra', 'India'],
        'Navi Mumbai'      => ['Maharashtra', 'India'],
        'Pimpri-Chinchwad' => ['Maharashtra', 'India'],
        'Pimpri'           => ['Maharashtra', 'India'],
        'Chinchwad'        => ['Maharashtra', 'India'],
        'Amravati'         => ['Maharashtra', 'India'],
        'Nanded'           => ['Maharashtra', 'India'],
        'Kolhapur'         => ['Maharashtra', 'India'],
        'Ulhasnagar'       => ['Maharashtra', 'India'],
        'Sangli'           => ['Maharashtra', 'India'],
        'Jalgaon'          => ['Maharashtra', 'India'],
        'Akola'            => ['Maharashtra', 'India'],
        'Latur'            => ['Maharashtra', 'India'],
        'Dhule'            => ['Maharashtra', 'India'],
        'Ahmednagar'       => ['Maharashtra', 'India'],
        'Ichalkaranji'     => ['Maharashtra', 'India'],
        'Chandrapur'       => ['Maharashtra', 'India'],
        'Parbhani'         => ['Maharashtra', 'India'],
        'Bhiwandi'         => ['Maharashtra', 'India'],
        'Panvel'           => ['Maharashtra', 'India'],
        'Malegaon'         => ['Maharashtra', 'India'],
        'Jalna'            => ['Maharashtra', 'India'],
        'Ratnagiri'        => ['Maharashtra', 'India'],
        'Satara'           => ['Maharashtra', 'India'],
        'Wardha'           => ['Maharashtra', 'India'],
        'Gondia'           => ['Maharashtra', 'India'],
        'Yavatmal'         => ['Maharashtra', 'India'],
        'Osmanabad'        => ['Maharashtra', 'India'],
        'Buldhana'         => ['Maharashtra', 'India'],
        'Washim'           => ['Maharashtra', 'India'],
        'Beed'             => ['Maharashtra', 'India'],
        'Alibag'           => ['Maharashtra', 'India'],
        'Shirdi'           => ['Maharashtra', 'India'],
        'Lonavala'         => ['Maharashtra', 'India'],
        'Matheran'         => ['Maharashtra', 'India'],
        'Vasai'            => ['Maharashtra', 'India'],
        'Virar'            => ['Maharashtra', 'India'],
        'Mira-Bhayandar'   => ['Maharashtra', 'India'],

        // ===== Manipur =====
        'Imphal'         => ['Manipur', 'India'],
        'Thoubal'        => ['Manipur', 'India'],
        'Bishnupur'      => ['Manipur', 'India'],
        'Churachandpur'  => ['Manipur', 'India'],

        // ===== Meghalaya =====
        'Shillong'  => ['Meghalaya', 'India'],
        'Tura'      => ['Meghalaya', 'India'],
        'Jowai'     => ['Meghalaya', 'India'],

        // ===== Mizoram =====
        'Aizawl'   => ['Mizoram', 'India'],
        'Lunglei'  => ['Mizoram', 'India'],
        'Champhai' => ['Mizoram', 'India'],

        // ===== Nagaland =====
        'Kohima'   => ['Nagaland', 'India'],
        'Dimapur'  => ['Nagaland', 'India'],

        // ===== Odisha =====
        'Bhubaneswar'    => ['Odisha', 'India'],
        'Cuttack'        => ['Odisha', 'India'],
        'Rourkela'       => ['Odisha', 'India'],
        'Brahmapur'      => ['Odisha', 'India'],
        'Berhampur'      => ['Odisha', 'India'],
        'Sambalpur'      => ['Odisha', 'India'],
        'Puri'           => ['Odisha', 'India'],
        'Balasore'       => ['Odisha', 'India'],
        'Bhadrak'        => ['Odisha', 'India'],
        'Baripada'       => ['Odisha', 'India'],
        'Jharsuguda'     => ['Odisha', 'India'],
        'Jeypore'        => ['Odisha', 'India'],
        'Barbil'         => ['Odisha', 'India'],
        'Angul'          => ['Odisha', 'India'],
        'Rayagada'       => ['Odisha', 'India'],
        'Koraput'        => ['Odisha', 'India'],
        'Bolangir'       => ['Odisha', 'India'],
        'Sundargarh'     => ['Odisha', 'India'],

        // ===== Punjab =====
        'Ludhiana'    => ['Punjab', 'India'],
        'Amritsar'    => ['Punjab', 'India'],
        'Jalandhar'   => ['Punjab', 'India'],
        'Patiala'     => ['Punjab', 'India'],
        'Bathinda'    => ['Punjab', 'India'],
        'Hoshiarpur'  => ['Punjab', 'India'],
        'Mohali'      => ['Punjab', 'India'],
        'Batala'      => ['Punjab', 'India'],
        'Pathankot'   => ['Punjab', 'India'],
        'Moga'        => ['Punjab', 'India'],
        'Phagwara'    => ['Punjab', 'India'],
        'Muktsar'     => ['Punjab', 'India'],
        'Barnala'     => ['Punjab', 'India'],
        'Firozpur'    => ['Punjab', 'India'],
        'Gurdaspur'   => ['Punjab', 'India'],
        'Kapurthala'  => ['Punjab', 'India'],
        'Sangrur'     => ['Punjab', 'India'],
        'Rupnagar'    => ['Punjab', 'India'],
        'Nawanshahr'  => ['Punjab', 'India'],

        // ===== Rajasthan =====
        'Jaipur'           => ['Rajasthan', 'India'],
        'Jodhpur'          => ['Rajasthan', 'India'],
        'Kota'             => ['Rajasthan', 'India'],
        'Bikaner'          => ['Rajasthan', 'India'],
        'Ajmer'            => ['Rajasthan', 'India'],
        'Udaipur'          => ['Rajasthan', 'India'],
        'Bhilwara'         => ['Rajasthan', 'India'],
        'Alwar'            => ['Rajasthan', 'India'],
        'Bharatpur'        => ['Rajasthan', 'India'],
        'Sikar'            => ['Rajasthan', 'India'],
        'Sri Ganganagar'   => ['Rajasthan', 'India'],
        'Sriganganagar'    => ['Rajasthan', 'India'],
        'Pali'             => ['Rajasthan', 'India'],
        'Barmer'           => ['Rajasthan', 'India'],
        'Jhalawar'         => ['Rajasthan', 'India'],
        'Tonk'             => ['Rajasthan', 'India'],
        'Churu'            => ['Rajasthan', 'India'],
        'Jhunjhunu'        => ['Rajasthan', 'India'],
        'Nagaur'           => ['Rajasthan', 'India'],
        'Beawar'           => ['Rajasthan', 'India'],
        'Hanumangarh'      => ['Rajasthan', 'India'],
        'Kishangarh'       => ['Rajasthan', 'India'],
        'Chittorgarh'      => ['Rajasthan', 'India'],
        'Pushkar'          => ['Rajasthan', 'India'],
        'Mount Abu'        => ['Rajasthan', 'India'],
        'Jaisalmer'        => ['Rajasthan', 'India'],
        'Nathdwara'        => ['Rajasthan', 'India'],
        'Neemrana'         => ['Rajasthan', 'India'],

        // ===== Sikkim =====
        'Gangtok'  => ['Sikkim', 'India'],
        'Namchi'   => ['Sikkim', 'India'],
        'Pelling'  => ['Sikkim', 'India'],

        // ===== Tamil Nadu =====
        'Chennai'          => ['Tamil Nadu', 'India'],
        'Madras'           => ['Tamil Nadu', 'India'],
        'Coimbatore'       => ['Tamil Nadu', 'India'],
        'Madurai'          => ['Tamil Nadu', 'India'],
        'Tiruchirappalli'  => ['Tamil Nadu', 'India'],
        'Trichy'           => ['Tamil Nadu', 'India'],
        'Salem'            => ['Tamil Nadu', 'India'],
        'Tirunelveli'      => ['Tamil Nadu', 'India'],
        'Tiruppur'         => ['Tamil Nadu', 'India'],
        'Ranipet'          => ['Tamil Nadu', 'India'],
        'Erode'            => ['Tamil Nadu', 'India'],
        'Vellore'          => ['Tamil Nadu', 'India'],
        'Thoothukudi'      => ['Tamil Nadu', 'India'],
        'Tuticorin'        => ['Tamil Nadu', 'India'],
        'Dindigul'         => ['Tamil Nadu', 'India'],
        'Thanjavur'        => ['Tamil Nadu', 'India'],
        'Tanjore'          => ['Tamil Nadu', 'India'],
        'Cuddalore'        => ['Tamil Nadu', 'India'],
        'Kanchipuram'      => ['Tamil Nadu', 'India'],
        'Ambattur'         => ['Tamil Nadu', 'India'],
        'Avadi'            => ['Tamil Nadu', 'India'],
        'Tambaram'         => ['Tamil Nadu', 'India'],
        'Nagercoil'        => ['Tamil Nadu', 'India'],
        'Hosur'            => ['Tamil Nadu', 'India'],
        'Kumbakonam'       => ['Tamil Nadu', 'India'],
        'Karur'            => ['Tamil Nadu', 'India'],
        'Rajapalayam'      => ['Tamil Nadu', 'India'],
        'Pudukkottai'      => ['Tamil Nadu', 'India'],
        'Sivakasi'         => ['Tamil Nadu', 'India'],
        'Namakkal'         => ['Tamil Nadu', 'India'],
        'Virudhunagar'     => ['Tamil Nadu', 'India'],
        'Pollachi'         => ['Tamil Nadu', 'India'],
        'Ooty'             => ['Tamil Nadu', 'India'],
        'Udhagamandalam'   => ['Tamil Nadu', 'India'],
        'Kodaikanal'       => ['Tamil Nadu', 'India'],
        'Chengalpattu'     => ['Tamil Nadu', 'India'],
        'Villupuram'       => ['Tamil Nadu', 'India'],
        'Nagapattinam'     => ['Tamil Nadu', 'India'],
        'Tiruvannamalai'   => ['Tamil Nadu', 'India'],
        'Theni'            => ['Tamil Nadu', 'India'],
        'Dharmapuri'       => ['Tamil Nadu', 'India'],
        'Krishnagiri'      => ['Tamil Nadu', 'India'],
        'Tiruvarur'        => ['Tamil Nadu', 'India'],
        'Gudiyatham'       => ['Tamil Nadu', 'India'],
        'Arakkonam'        => ['Tamil Nadu', 'India'],

        // ===== Telangana =====
        'Hyderabad'     => ['Telangana', 'India'],
        'Secunderabad'  => ['Telangana', 'India'],
        'Warangal'      => ['Telangana', 'India'],
        'Nizamabad'     => ['Telangana', 'India'],
        'Khammam'       => ['Telangana', 'India'],
        'Karimnagar'    => ['Telangana', 'India'],
        'Ramagundam'    => ['Telangana', 'India'],
        'Mahbubnagar'   => ['Telangana', 'India'],
        'Nalgonda'      => ['Telangana', 'India'],
        'Adilabad'      => ['Telangana', 'India'],
        'Siddipet'      => ['Telangana', 'India'],
        'Suryapet'      => ['Telangana', 'India'],
        'Miryalaguda'   => ['Telangana', 'India'],
        'Mancherial'    => ['Telangana', 'India'],
        'Sangareddy'    => ['Telangana', 'India'],
        'Medak'         => ['Telangana', 'India'],
        'Jagtial'       => ['Telangana', 'India'],
        'Nirmal'        => ['Telangana', 'India'],

        // ===== Tripura =====
        'Agartala'     => ['Tripura', 'India'],
        'Dharmanagar'  => ['Tripura', 'India'],
        'Kailasahar'   => ['Tripura', 'India'],

        // ===== Uttar Pradesh =====
        'Lucknow'        => ['Uttar Pradesh', 'India'],
        'Kanpur'         => ['Uttar Pradesh', 'India'],
        'Ghaziabad'      => ['Uttar Pradesh', 'India'],
        'Agra'           => ['Uttar Pradesh', 'India'],
        'Meerut'         => ['Uttar Pradesh', 'India'],
        'Varanasi'       => ['Uttar Pradesh', 'India'],
        'Banaras'        => ['Uttar Pradesh', 'India'],
        'Allahabad'      => ['Uttar Pradesh', 'India'],
        'Prayagraj'      => ['Uttar Pradesh', 'India'],
        'Noida'          => ['Uttar Pradesh', 'India'],
        'Bareilly'       => ['Uttar Pradesh', 'India'],
        'Aligarh'        => ['Uttar Pradesh', 'India'],
        'Moradabad'      => ['Uttar Pradesh', 'India'],
        'Saharanpur'     => ['Uttar Pradesh', 'India'],
        'Gorakhpur'      => ['Uttar Pradesh', 'India'],
        'Firozabad'      => ['Uttar Pradesh', 'India'],
        'Jhansi'         => ['Uttar Pradesh', 'India'],
        'Muzaffarnagar'  => ['Uttar Pradesh', 'India'],
        'Mathura'        => ['Uttar Pradesh', 'India'],
        'Rampur'         => ['Uttar Pradesh', 'India'],
        'Shahjahanpur'   => ['Uttar Pradesh', 'India'],
        'Hapur'          => ['Uttar Pradesh', 'India'],
        'Etawah'         => ['Uttar Pradesh', 'India'],
        'Sambhal'        => ['Uttar Pradesh', 'India'],
        'Azamgarh'       => ['Uttar Pradesh', 'India'],
        'Sitapur'        => ['Uttar Pradesh', 'India'],
        'Bahraich'       => ['Uttar Pradesh', 'India'],
        'Unnao'          => ['Uttar Pradesh', 'India'],
        'Rae Bareli'     => ['Uttar Pradesh', 'India'],
        'Sultanpur'      => ['Uttar Pradesh', 'India'],
        'Jaunpur'        => ['Uttar Pradesh', 'India'],
        'Bijnor'         => ['Uttar Pradesh', 'India'],
        'Bulandshahr'    => ['Uttar Pradesh', 'India'],
        'Ballia'         => ['Uttar Pradesh', 'India'],
        'Gonda'          => ['Uttar Pradesh', 'India'],
        'Greater Noida'  => ['Uttar Pradesh', 'India'],
        'Vrindavan'      => ['Uttar Pradesh', 'India'],
        'Ayodhya'        => ['Uttar Pradesh', 'India'],
        'Faizabad'       => ['Uttar Pradesh', 'India'],
        'Kushinagar'     => ['Uttar Pradesh', 'India'],
        'Mainpuri'       => ['Uttar Pradesh', 'India'],
        'Hathras'        => ['Uttar Pradesh', 'India'],
        'Kannauj'        => ['Uttar Pradesh', 'India'],

        // ===== Uttarakhand =====
        'Dehradun'    => ['Uttarakhand', 'India'],
        'Haridwar'    => ['Uttarakhand', 'India'],
        'Roorkee'     => ['Uttarakhand', 'India'],
        'Haldwani'    => ['Uttarakhand', 'India'],
        'Rudrapur'    => ['Uttarakhand', 'India'],
        'Kashipur'    => ['Uttarakhand', 'India'],
        'Rishikesh'   => ['Uttarakhand', 'India'],
        'Nainital'    => ['Uttarakhand', 'India'],
        'Mussoorie'   => ['Uttarakhand', 'India'],
        'Pithoragarh' => ['Uttarakhand', 'India'],
        'Almora'      => ['Uttarakhand', 'India'],

        // ===== West Bengal =====
        'Kolkata'        => ['West Bengal', 'India'],
        'Calcutta'       => ['West Bengal', 'India'],
        'Howrah'         => ['West Bengal', 'India'],
        'Durgapur'       => ['West Bengal', 'India'],
        'Asansol'        => ['West Bengal', 'India'],
        'Siliguri'       => ['West Bengal', 'India'],
        'Bardhaman'      => ['West Bengal', 'India'],
        'Burdwan'        => ['West Bengal', 'India'],
        'Kharagpur'      => ['West Bengal', 'India'],
        'Haldia'         => ['West Bengal', 'India'],
        'Bhatpara'       => ['West Bengal', 'India'],
        'Habra'          => ['West Bengal', 'India'],
        'Raiganj'        => ['West Bengal', 'India'],
        'Santipur'       => ['West Bengal', 'India'],
        'Balurghat'      => ['West Bengal', 'India'],
        'Krishnanagar'   => ['West Bengal', 'India'],
        'Bankura'        => ['West Bengal', 'India'],
        'Murshidabad'    => ['West Bengal', 'India'],
        'Barasat'        => ['West Bengal', 'India'],
        'Barrackpore'    => ['West Bengal', 'India'],
        'Purulia'        => ['West Bengal', 'India'],
        'Malda'          => ['West Bengal', 'India'],
        'English Bazar'  => ['West Bengal', 'India'],
        'Raniganj'       => ['West Bengal', 'India'],
        'Cooch Behar'    => ['West Bengal', 'India'],
        'Jalpaiguri'     => ['West Bengal', 'India'],
        'Darjeeling'     => ['West Bengal', 'India'],
        'Alipurduar'     => ['West Bengal', 'India'],
        'Bolpur'         => ['West Bengal', 'India'],
        'Shantiniketan'  => ['West Bengal', 'India'],
        'Kalyani'        => ['West Bengal', 'India'],
        'Berhampore'     => ['West Bengal', 'India'],

        // ===== Union Territories =====

        // Delhi
        'Delhi'           => ['Delhi', 'India'],
        'New Delhi'       => ['Delhi', 'India'],
        'Dwarka'          => ['Delhi', 'India'],
        'Rohini'          => ['Delhi', 'India'],
        'Janakpuri'       => ['Delhi', 'India'],
        'Pitampura'       => ['Delhi', 'India'],
        'Shahdara'        => ['Delhi', 'India'],
        'Laxmi Nagar'     => ['Delhi', 'India'],
        'Mayur Vihar'     => ['Delhi', 'India'],
        'Saket'           => ['Delhi', 'India'],
        'Vasant Kunj'     => ['Delhi', 'India'],
        'Karol Bagh'      => ['Delhi', 'India'],
        'Paharganj'       => ['Delhi', 'India'],
        'Lajpat Nagar'    => ['Delhi', 'India'],
        'Hauz Khas'       => ['Delhi', 'India'],
        'Connaught Place' => ['Delhi', 'India'],

        // Chandigarh
        'Chandigarh'  => ['Chandigarh', 'India'],
        'Manimajra'   => ['Chandigarh', 'India'],

        // Puducherry
        'Puducherry'  => ['Puducherry', 'India'],
        'Pondicherry' => ['Puducherry', 'India'],
        'Karaikal'    => ['Puducherry', 'India'],
        'Yanam'       => ['Puducherry', 'India'],
        'Mahe'        => ['Puducherry', 'India'],

        // J&K
        'Srinagar'    => ['Jammu and Kashmir', 'India'],
        'Jammu'       => ['Jammu and Kashmir', 'India'],
        'Baramulla'   => ['Jammu and Kashmir', 'India'],
        'Anantnag'    => ['Jammu and Kashmir', 'India'],
        'Udhampur'    => ['Jammu and Kashmir', 'India'],
        'Kathua'      => ['Jammu and Kashmir', 'India'],

        // Ladakh
        'Leh'    => ['Ladakh', 'India'],
        'Kargil' => ['Ladakh', 'India'],

        // Andaman
        'Port Blair' => ['Andaman and Nicobar Islands', 'India'],

        // Lakshadweep
        'Kavaratti' => ['Lakshadweep', 'India'],

        // Dadra & Nagar Haveli / Daman & Diu
        'Silvassa' => ['Dadra and Nagar Haveli and Daman and Diu', 'India'],
        'Daman'    => ['Dadra and Nagar Haveli and Daman and Diu', 'India'],
        'Diu'      => ['Dadra and Nagar Haveli and Daman and Diu', 'India'],
    ];

    // Build lowercase-keyed lookup
    $data = [];
    foreach ($raw as $city => [$state, $country]) {
        $key        = strtolower(trim($city));
        $data[$key] = [
            'city'    => $city,   // canonical display name
            'state'   => $state,
            'country' => $country,
        ];
    }
    return $data;
}

/**
 * Look up state & country for a city (case-insensitive).
 *
 * @param  string      $city  City name (any casing)
 * @return array|null  ['state'=>'Karnataka','country'=>'India','city'=>'Mysuru'] or null
 */
function getCityStateCountry(string $city): ?array {
    $key  = strtolower(trim($city));
    $data = _getCityStateData();
    return $data[$key] ?? null;
}

/**
 * Validate that a city+state combination is correct.
 *
 * @param  string $city
 * @param  string $state
 * @return bool   true if valid or city is unknown (lenient for unknown cities)
 */
function isValidCityState(string $city, string $state): bool {
    $result = getCityStateCountry($city);
    if ($result === null) {
        // Unknown city — we allow it (don't block edge cases)
        return true;
    }
    return strtolower(trim($result['state'])) === strtolower(trim($state));
}

/**
 * Return sorted list of all city canonical names.
 * Used to build <select> dropdowns in PHP templates.
 *
 * @return string[]
 */
function getAllCityNames(): array {
    $data   = _getCityStateData();
    $cities = array_column($data, 'city');
    // Remove duplicates (aliases like Mysore & Mysuru both map to Mysuru in display)
    $cities = array_unique($cities);
    sort($cities);
    return $cities;
}
