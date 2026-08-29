// ============================================================
// city_state_map.js — India City → State Mapping
// BookResale Project
//
// Usage:
//   CityStateMap.lookup("Mysuru")     → { state: "Karnataka", country: "India" }
//   CityStateMap.lookup("Mysore")     → { state: "Karnataka", country: "India" }
//   CityStateMap.lookup("Chennai")    → { state: "Tamil Nadu", country: "India" }
//   CityStateMap.lookup("unknown")    → null
//
//   CityStateMap.autoFill(cityInputEl, stateInputEl, countryInputEl, badgeEl)
//     — Wires a city input/select to auto-populate state & country.
// ============================================================

window.CityStateMap = (function () {

    // -------------------------------------------------------
    // RAW DATA: city (lowercase, trimmed) → { state, country }
    // -------------------------------------------------------
    const _map = {};

    // Helper to register cities in bulk
    function _add(state, country, cities) {
        cities.forEach(function (city) {
            _map[city.toLowerCase().trim()] = { state: state, country: country };
        });
    }

    // ===== INDIA — State by State =====

    _add('Andhra Pradesh', 'India', [
        'Visakhapatnam', 'Vijayawada', 'Guntur', 'Nellore', 'Kurnool',
        'Rajahmundry', 'Kakinada', 'Tirupati', 'Anantapur', 'Kadapa',
        'Eluru', 'Ongole', 'Nandyal', 'Vizianagaram', 'Proddatur',
        'Chittoor', 'Hindupur', 'Bhimavaram', 'Machilipatnam', 'Adoni',
        'Tenali', 'Tadpatri', 'Amaravati', 'Srikakulam', 'Narasaraopet'
    ]);

    _add('Arunachal Pradesh', 'India', [
        'Itanagar', 'Naharlagun', 'Pasighat', 'Tawang', 'Ziro',
        'Bomdila', 'Along', 'Tezu', 'Khonsa', 'Roing'
    ]);

    _add('Assam', 'India', [
        'Guwahati', 'Dibrugarh', 'Silchar', 'Jorhat', 'Nagaon',
        'Tinsukia', 'Tezpur', 'Bongaigaon', 'Dhubri', 'Diphu',
        'North Lakhimpur', 'Sivasagar', 'Goalpara', 'Barpeta', 'Karimganj'
    ]);

    _add('Bihar', 'India', [
        'Patna', 'Gaya', 'Bhagalpur', 'Muzaffarpur', 'Purnia',
        'Darbhanga', 'Bihar Sharif', 'Ara', 'Begusarai', 'Katihar',
        'Munger', 'Chapra', 'Saharsa', 'Motihari', 'Sasaram',
        'Hajipur', 'Dehri', 'Siwan', 'Buxar', 'Sitamarhi',
        'Jehanabad', 'Aurangabad', 'Nawada', 'Supaul', 'Kishanganj'
    ]);

    _add('Chhattisgarh', 'India', [
        'Raipur', 'Bhilai', 'Durg', 'Bilaspur', 'Korba',
        'Rajnandgaon', 'Jagdalpur', 'Raigarh', 'Ambikapur', 'Mahasamund',
        'Dhamtari', 'Chirmiri', 'Bhatapara', 'Naila Janjgir', 'Dongargarh'
    ]);

    _add('Goa', 'India', [
        'Panaji', 'Margao', 'Vasco da Gama', 'Mapusa', 'Ponda',
        'Bicholim', 'Curchorem', 'Sanquelim', 'Valpoi', 'Calangute',
        'Candolim', 'Colva', 'Anjuna', 'Morjim', 'Baga'
    ]);

    _add('Gujarat', 'India', [
        'Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Bhavnagar',
        'Jamnagar', 'Junagadh', 'Gandhi Nagar', 'Gandhinagar', 'Anand',
        'Navsari', 'Morbi', 'Nadiad', 'Surendranagar', 'Bharuch',
        'Mehsana', 'Bhuj', 'Porbandar', 'Palanpur', 'Valsad',
        'Amreli', 'Deesa', 'Botad', 'Godhra', 'Dahod',
        'Veraval', 'Gandhidham', 'Dwarka', 'Somnath', 'Ankleshwar'
    ]);

    _add('Haryana', 'India', [
        'Faridabad', 'Gurgaon', 'Gurugram', 'Panipat', 'Ambala',
        'Yamunanagar', 'Rohtak', 'Hisar', 'Karnal', 'Sonipat',
        'Panchkula', 'Bhiwani', 'Sirsa', 'Bahadurgarh', 'Jind',
        'Thanesar', 'Kaithal', 'Rewari', 'Palwal', 'Narnaul',
        'Hansi', 'Fatehabad', 'Mewat', 'Mahendragarh', 'Jhajjar'
    ]);

    _add('Himachal Pradesh', 'India', [
        'Shimla', 'Dharamsala', 'Solan', 'Mandi', 'Palampur',
        'Baddi', 'Nahan', 'Hamirpur', 'Una', 'Chamba',
        'Kullu', 'Manali', 'Bilaspur', 'Kangra', 'Keylong'
    ]);

    _add('Jharkhand', 'India', [
        'Ranchi', 'Jamshedpur', 'Dhanbad', 'Bokaro', 'Deoghar',
        'Phusro', 'Hazaribagh', 'Giridih', 'Ramgarh', 'Medininagar',
        'Chaibasa', 'Chatra', 'Gumla', 'Simdega', 'Pakur',
        'Dumka', 'Lohardaga', 'Khunti', 'Seraikela', 'Koderma'
    ]);

    _add('Karnataka', 'India', [
        'Bangalore', 'Bengaluru', 'Mysore', 'Mysuru', 'Hubli',
        'Mangalore', 'Mangaluru', 'Belagavi', 'Belgaum', 'Kalaburagi',
        'Gulbarga', 'Davanagere', 'Bellary', 'Ballari', 'Bijapur',
        'Vijayapura', 'Shivamogga', 'Shimoga', 'Tumkur', 'Tumakuru',
        'Raichur', 'Bidar', 'Hospet', 'Gadag', 'Udupi',
        'Dharwad', 'Chitradurga', 'Hassan', 'Mandya', 'Chikkamagaluru',
        'Chikmagalur', 'Kolar', 'Bagalkot', 'Haveri', 'Koppal',
        'Yadgir', 'Chamarajanagar', 'Kodagu', 'Madikeri', 'Shravanabelagola',
        'Robertsonpet', 'Gangavathi', 'Gokak', 'Ilkal', 'Ranibennur',
        'Arsikere', 'Tiptur', 'Sira', 'Channapatna', 'Ramanagara',
        'Hasan', 'Sakleshpur', 'Puttur', 'Sullia', 'Bantval',
        'Kundapur', 'Bhatkal', 'Karwar', 'Sirsi', 'Yellapur'
    ]);

    _add('Kerala', 'India', [
        'Thiruvananthapuram', 'Trivandrum', 'Kochi', 'Cochin', 'Kozhikode',
        'Calicut', 'Thrissur', 'Trichur', 'Kannur', 'Cannanore',
        'Kollam', 'Quilon', 'Alappuzha', 'Alleppey', 'Palakkad',
        'Palghat', 'Malappuram', 'Ernakulam', 'Kottayam', 'Kasaragod',
        'Kasargod', 'Idukki', 'Wayanad', 'Pathanamthitta', 'Tirur',
        'Thalassery', 'Kunnamkulam', 'Guruvayur', 'Kayamkulam', 'Ponnani',
        'Chalakudy', 'Ottappalam', 'Perinthalmanna', 'Manjeri', 'Tiruvalla',
        'Changanassery', 'Kanhangad', 'Vadakara', 'Shoranur', 'Vatakara'
    ]);

    _add('Madhya Pradesh', 'India', [
        'Bhopal', 'Indore', 'Jabalpur', 'Gwalior', 'Ujjain',
        'Sagar', 'Dewas', 'Satna', 'Ratlam', 'Rewa',
        'Katni', 'Singrauli', 'Burhanpur', 'Khandwa', 'Bhind',
        'Chhindwara', 'Guna', 'Shivpuri', 'Vidisha', 'Chhatarpur',
        'Damoh', 'Mandsaur', 'Khargone', 'Neemuch', 'Pithampur',
        'Hoshangabad', 'Narmadapuram', 'Itarsi', 'Seoni', 'Mandla',
        'Datia', 'Morena', 'Betul', 'Dhar', 'Balaghat'
    ]);

    _add('Maharashtra', 'India', [
        'Mumbai', 'Pune', 'Nagpur', 'Thane', 'Nashik',
        'Aurangabad', 'Solapur', 'Kalyani', 'Kalyan', 'Mira-Bhayandar',
        'Vasai-Virar', 'Vasai', 'Virar', 'Navi Mumbai', 'Pimpri-Chinchwad',
        'Pimpri', 'Chinchwad', 'Amravati', 'Nanded', 'Kolhapur',
        'Ulhasnagar', 'Sangli', 'Jalgaon', 'Akola', 'Latur',
        'Dhule', 'Ahmednagar', 'Ichalkaranji', 'Chandrapur', 'Parbhani',
        'Bhiwandi', 'Panvel', 'Malegaon', 'Jalna', 'Ratnagiri',
        'Satara', 'Wardha', 'Gondia', 'Bid', 'Yavatmal',
        'Osmanabad', 'Buldhana', 'Hingoli', 'Washim', 'Beed',
        'Alibag', 'Shirdi', 'Lonavala', 'Mahabaleshwar', 'Matheran'
    ]);

    _add('Manipur', 'India', [
        'Imphal', 'Thoubal', 'Bishnupur', 'Churachandpur', 'Kakching',
        'Senapati', 'Ukhrul', 'Chandel', 'Jiribam', 'Tamenglong'
    ]);

    _add('Meghalaya', 'India', [
        'Shillong', 'Tura', 'Jowai', 'Nongstoin', 'Williamnagar',
        'Baghmara', 'Ampati', 'Resubelpara', 'Mairang', 'Nongpoh'
    ]);

    _add('Mizoram', 'India', [
        'Aizawl', 'Lunglei', 'Saiha', 'Champhai', 'Kolasib',
        'Serchhip', 'Lawngtlai', 'Mamit', 'Hnahthial', 'Saitual'
    ]);

    _add('Nagaland', 'India', [
        'Kohima', 'Dimapur', 'Mokokchung', 'Tuensang', 'Wokha',
        'Zunheboto', 'Phek', 'Mon', 'Kiphire', 'Longleng'
    ]);

    _add('Odisha', 'India', [
        'Bhubaneswar', 'Cuttack', 'Rourkela', 'Brahmapur', 'Berhampur',
        'Sambalpur', 'Puri', 'Balasore', 'Bhadrak', 'Baripada',
        'Jharsuguda', 'Jeypore', 'Barbil', 'Angul', 'Dhenkanal',
        'Kendujhar', 'Kendrapara', 'Phulbani', 'Rayagada', 'Koraput',
        'Bolangir', 'Sundargarh', 'Paralakhemundi', 'Jajpur', 'Jagatsinghpur'
    ]);

    _add('Punjab', 'India', [
        'Ludhiana', 'Amritsar', 'Jalandhar', 'Patiala', 'Bathinda',
        'Hoshiarpur', 'Mohali', 'Batala', 'Pathankot', 'Moga',
        'Abohar', 'Malerkotla', 'Khanna', 'Phagwara', 'Muktsar',
        'Barnala', 'Rajpura', 'Firozpur', 'Gurdaspur', 'Kapurthala',
        'Sangrur', 'Fazilka', 'Ropar', 'Rupnagar', 'Nawanshahr'
    ]);

    _add('Rajasthan', 'India', [
        'Jaipur', 'Jodhpur', 'Kota', 'Bikaner', 'Ajmer',
        'Udaipur', 'Bhilwara', 'Alwar', 'Bharatpur', 'Sikar',
        'Sri Ganganagar', 'Sriganganagar', 'Pali', 'Barmer', 'Jhalawar',
        'Tonk', 'Churu', 'Jhunjhunu', 'Nagaur', 'Sawai Madhopur',
        'Beawar', 'Hanumangarh', 'Gangapur City', 'Kishangarh', 'Chittorgarh',
        'Baran', 'Dholpur', 'Banswara', 'Dausa', 'Jalore',
        'Bundi', 'Karauli', 'Dungarpur', 'Pratapgarh', 'Rajsamand',
        'Pushkar', 'Mount Abu', 'Jaisalmer', 'Nathdwara', 'Neemrana'
    ]);

    _add('Sikkim', 'India', [
        'Gangtok', 'Namchi', 'Gyalshing', 'Mangan', 'Rangpo',
        'Jorethang', 'Singtam', 'Nayabazar', 'Ravangla', 'Pelling'
    ]);

    _add('Tamil Nadu', 'India', [
        'Chennai', 'Madras', 'Coimbatore', 'Madurai', 'Tiruchirappalli',
        'Trichy', 'Salem', 'Tirunelveli', 'Tiruppur', 'Ranipet',
        'Erode', 'Vellore', 'Thoothukudi', 'Tuticorin', 'Dindigul',
        'Thanjavur', 'Tanjore', 'Cuddalore', 'Kanchipuram', 'Ambattur',
        'Avadi', 'Tambaram', 'Nagercoil', 'Hosur', 'Kumbakonam',
        'Karur', 'Rajapalayam', 'Pudukkottai', 'Sivakasi', 'Namakkal',
        'Virudhunagar', 'Pollachi', 'Ooty', 'Udhagamandalam', 'Kodaikanal',
        'Chengalpattu', 'Villupuram', 'Nagapattinam', 'Ariyalur', 'Perambalur',
        'Theni', 'Dharmapuri', 'Krishnagiri', 'Tiruvarur', 'Tiruvannamalai',
        'Vellore', 'Gudiyatham', 'Arakkonam', 'Tiruvottiyur', 'Pallavaram'
    ]);

    _add('Telangana', 'India', [
        'Hyderabad', 'Secunderabad', 'Warangal', 'Nizamabad', 'Khammam',
        'Karimnagar', 'Ramagundam', 'Mahbubnagar', 'Nalgonda', 'Adilabad',
        'Siddipet', 'Suryapet', 'Miryalaguda', 'Mancherial', 'Kothagudem',
        'Bodhan', 'Narayanpet', 'Sangareddy', 'Medak', 'Jagtial',
        'Peddapalli', 'Bhongir', 'Vikarabad', 'Wanaparthy', 'Gadwal',
        'Nirmal', 'Nagarkurnool', 'Bhadradri', 'Mulugu', 'Yadadri'
    ]);

    _add('Tripura', 'India', [
        'Agartala', 'Udaipur', 'Dharmanagar', 'Kailasahar', 'Belonia',
        'Ambassa', 'Khowai', 'Sonamura', 'Sabroom', 'Kumarghat'
    ]);

    _add('Uttar Pradesh', 'India', [
        'Lucknow', 'Kanpur', 'Ghaziabad', 'Agra', 'Meerut',
        'Varanasi', 'Banaras', 'Allahabad', 'Prayagraj', 'Faridabad',
        'Rajghat', 'Noida', 'Bareilly', 'Aligarh', 'Moradabad',
        'Saharanpur', 'Gorakhpur', 'Firozabad', 'Jhansi', 'Muzaffarnagar',
        'Mathura', 'Rampur', 'Shahjahanpur', 'Farrukhabad', 'Mau',
        'Hapur', 'Etawah', 'Sambhal', 'Amroha', 'Hardoi',
        'Azamgarh', 'Sitapur', 'Bahraich', 'Lakhimpur', 'Unnao',
        'Rae Bareli', 'Sultanpur', 'Jaunpur', 'Bijnor', 'Bulandshahr',
        'Orai', 'Ballia', 'Gonda', 'Deoria', 'Akbarpur',
        'Pratapgarh', 'Banda', 'Fatehpur', 'Hamirpur', 'Mainpuri',
        'Etah', 'Badaun', 'Kannauj', 'Kasganj', 'Hathras',
        'Greater Noida', 'Vrindavan', 'Ayodhya', 'Faizabad', 'Kushinagar'
    ]);

    _add('Uttarakhand', 'India', [
        'Dehradun', 'Haridwar', 'Roorkee', 'Haldwani', 'Rudrapur',
        'Kashipur', 'Rishikesh', 'Kotdwar', 'Ramnagar', 'Pithoragarh',
        'Almora', 'Nainital', 'Mussoorie', 'Bageshwar', 'Chamoli',
        'Tehri', 'Uttarkashi', 'Champawat', 'Pauri', 'Rudraprayag'
    ]);

    _add('West Bengal', 'India', [
        'Kolkata', 'Calcutta', 'Howrah', 'Durgapur', 'Asansol',
        'Siliguri', 'Maheshtala', 'Rajpur Sonarpur', 'South Dum Dum', 'Bardhaman',
        'Burdwan', 'Kharagpur', 'Haldia', 'Jamuria', 'Bhatpara',
        'Madhyamgram', 'Habra', 'Raiganj', 'Santipur', 'Balurghat',
        'Krishnanagar', 'Bankura', 'Murshidabad', 'Barasat', 'Barrackpore',
        'Purulia', 'Malda', 'English Bazar', 'Raniganj', 'Dalkhola',
        'Cooch Behar', 'Jalpaiguri', 'Darjeeling', 'Alipurduar', 'Bishnupur',
        'Bolpur', 'Shantiniketan', 'Kalyani', 'Berhampore', 'Suri'
    ]);

    // ===== UNION TERRITORIES =====

    _add('Delhi', 'India', [
        'Delhi', 'New Delhi', 'South Delhi', 'North Delhi', 'East Delhi',
        'West Delhi', 'Central Delhi', 'Dwarka', 'Rohini', 'Janakpuri',
        'Pitampura', 'Shahdara', 'Laxmi Nagar', 'Preet Vihar', 'Mayur Vihar',
        'Noida Extension', 'Saket', 'Vasant Kunj', 'Greater Kailash', 'Nehru Place',
        'Connaught Place', 'Karol Bagh', 'Paharganj', 'Lajpat Nagar', 'Hauz Khas'
    ]);

    _add('Chandigarh', 'India', [
        'Chandigarh', 'Manimajra', 'Daria', 'Hallomajra', 'Industrial Area'
    ]);

    _add('Puducherry', 'India', [
        'Puducherry', 'Pondicherry', 'Karaikal', 'Yanam', 'Mahe'
    ]);

    _add('Jammu and Kashmir', 'India', [
        'Srinagar', 'Jammu', 'Baramulla', 'Sopore', 'Anantnag',
        'Udhampur', 'Kathua', 'Poonch', 'Rajouri', 'Kulgam',
        'Bandipore', 'Kupwara', 'Pulwama', 'Shopian', 'Doda',
        'Ramban', 'Reasi', 'Kishtwar', 'Samba', 'Ganderbal'
    ]);

    _add('Ladakh', 'India', [
        'Leh', 'Kargil', 'Nubra', 'Zanskar', 'Diskit'
    ]);

    _add('Andaman and Nicobar Islands', 'India', [
        'Port Blair', 'Garacharma', 'Bamboo Flat', 'Diglipur', 'Car Nicobar'
    ]);

    _add('Lakshadweep', 'India', [
        'Kavaratti', 'Agatti', 'Androth', 'Amini', 'Kalpeni'
    ]);

    _add('Dadra and Nagar Haveli and Daman and Diu', 'India', [
        'Silvassa', 'Daman', 'Diu', 'Dadra', 'Nagar Haveli',
        'Amli', 'Khadoli', 'Naroli', 'Khanvel'
    ]);

    // -------------------------------------------------------
    // PUBLIC API
    // -------------------------------------------------------

    /**
     * Look up city → { state, country } or null if not found.
     * @param {string} city
     * @returns {{ state: string, country: string }|null}
     */
    function lookup(city) {
        if (!city || typeof city !== 'string') return null;
        var key = city.toLowerCase().trim();
        return _map[key] || null;
    }

    /**
     * Get sorted list of all cities for a <select> dropdown.
     * @returns {string[]}
     */
    function allCities() {
        return Object.keys(_map)
            .map(function (k) {
                // return the original casing stored in values — we reconstruct from _map key
                // Actually let's return proper cased versions stored separately
                return _map[k]._origCity || k;
            })
            .sort();
    }

    /**
     * Get the canonical (display) list of all cities.
     * @returns {Array<{city: string, state: string, country: string}>}
     */
    function allEntries() {
        return Object.keys(_map).map(function (k) {
            return { city: _canonicalCities[k] || k, state: _map[k].state, country: _map[k].country };
        }).sort(function (a, b) { return a.city.localeCompare(b.city); });
    }

    // Build canonical city names (proper casing) by re-running the data
    var _canonicalCities = {};
    (function buildCanonical() {
        var STATES = {
            'Andhra Pradesh': ['Visakhapatnam','Vijayawada','Guntur','Nellore','Kurnool','Rajahmundry','Kakinada','Tirupati','Anantapur','Kadapa','Eluru','Ongole','Nandyal','Vizianagaram','Proddatur','Chittoor','Hindupur','Bhimavaram','Machilipatnam','Adoni','Tenali','Tadpatri','Amaravati','Srikakulam','Narasaraopet'],
            'Arunachal Pradesh': ['Itanagar','Naharlagun','Pasighat','Tawang','Ziro','Bomdila','Along','Tezu','Khonsa','Roing'],
            'Assam': ['Guwahati','Dibrugarh','Silchar','Jorhat','Nagaon','Tinsukia','Tezpur','Bongaigaon','Dhubri','Diphu','North Lakhimpur','Sivasagar','Goalpara','Barpeta','Karimganj'],
            'Bihar': ['Patna','Gaya','Bhagalpur','Muzaffarpur','Purnia','Darbhanga','Bihar Sharif','Ara','Begusarai','Katihar','Munger','Chapra','Saharsa','Motihari','Sasaram','Hajipur','Dehri','Siwan','Buxar','Sitamarhi','Jehanabad','Aurangabad','Nawada','Supaul','Kishanganj'],
            'Chhattisgarh': ['Raipur','Bhilai','Durg','Bilaspur','Korba','Rajnandgaon','Jagdalpur','Raigarh','Ambikapur','Mahasamund','Dhamtari','Chirmiri','Bhatapara','Naila Janjgir','Dongargarh'],
            'Goa': ['Panaji','Margao','Vasco da Gama','Mapusa','Ponda','Bicholim','Curchorem','Sanquelim','Valpoi','Calangute','Candolim','Colva','Anjuna','Morjim','Baga'],
            'Gujarat': ['Ahmedabad','Surat','Vadodara','Rajkot','Bhavnagar','Jamnagar','Junagadh','Gandhinagar','Gandhi Nagar','Anand','Navsari','Morbi','Nadiad','Surendranagar','Bharuch','Mehsana','Bhuj','Porbandar','Palanpur','Valsad','Amreli','Deesa','Botad','Godhra','Dahod','Veraval','Gandhidham','Dwarka','Somnath','Ankleshwar'],
            'Haryana': ['Faridabad','Gurgaon','Gurugram','Panipat','Ambala','Yamunanagar','Rohtak','Hisar','Karnal','Sonipat','Panchkula','Bhiwani','Sirsa','Bahadurgarh','Jind','Thanesar','Kaithal','Rewari','Palwal','Narnaul','Hansi','Fatehabad','Mewat','Mahendragarh','Jhajjar'],
            'Himachal Pradesh': ['Shimla','Dharamsala','Solan','Mandi','Palampur','Baddi','Nahan','Hamirpur','Una','Chamba','Kullu','Manali','Bilaspur','Kangra','Keylong'],
            'Jharkhand': ['Ranchi','Jamshedpur','Dhanbad','Bokaro','Deoghar','Phusro','Hazaribagh','Giridih','Ramgarh','Medininagar','Chaibasa','Chatra','Gumla','Simdega','Pakur','Dumka','Lohardaga','Khunti','Seraikela','Koderma'],
            'Karnataka': ['Bangalore','Bengaluru','Mysore','Mysuru','Hubli','Mangalore','Mangaluru','Belagavi','Belgaum','Kalaburagi','Gulbarga','Davanagere','Bellary','Ballari','Bijapur','Vijayapura','Shivamogga','Shimoga','Tumkur','Tumakuru','Raichur','Bidar','Hospet','Gadag','Udupi','Dharwad','Chitradurga','Hassan','Mandya','Chikkamagaluru','Chikmagalur','Kolar','Bagalkot','Haveri','Koppal','Yadgir','Chamarajanagar','Kodagu','Madikeri','Shravanabelagola','Robertsonpet','Gangavathi','Gokak','Ilkal','Ranibennur','Arsikere','Tiptur','Sira','Channapatna','Ramanagara','Hasan','Sakleshpur','Puttur','Sullia','Bantval','Kundapur','Bhatkal','Karwar','Sirsi','Yellapur'],
            'Kerala': ['Thiruvananthapuram','Trivandrum','Kochi','Cochin','Kozhikode','Calicut','Thrissur','Trichur','Kannur','Cannanore','Kollam','Quilon','Alappuzha','Alleppey','Palakkad','Palghat','Malappuram','Ernakulam','Kottayam','Kasaragod','Kasargod','Idukki','Wayanad','Pathanamthitta','Tirur','Thalassery','Kunnamkulam','Guruvayur','Kayamkulam','Ponnani','Chalakudy','Ottappalam','Perinthalmanna','Manjeri','Tiruvalla','Changanassery','Kanhangad','Vadakara','Shoranur','Vatakara'],
            'Madhya Pradesh': ['Bhopal','Indore','Jabalpur','Gwalior','Ujjain','Sagar','Dewas','Satna','Ratlam','Rewa','Katni','Singrauli','Burhanpur','Khandwa','Bhind','Chhindwara','Guna','Shivpuri','Vidisha','Chhatarpur','Damoh','Mandsaur','Khargone','Neemuch','Pithampur','Hoshangabad','Narmadapuram','Itarsi','Seoni','Mandla','Datia','Morena','Betul','Dhar','Balaghat'],
            'Maharashtra': ['Mumbai','Pune','Nagpur','Thane','Nashik','Aurangabad','Solapur','Kalyan','Mira-Bhayandar','Vasai-Virar','Vasai','Virar','Navi Mumbai','Pimpri-Chinchwad','Pimpri','Chinchwad','Amravati','Nanded','Kolhapur','Ulhasnagar','Sangli','Jalgaon','Akola','Latur','Dhule','Ahmednagar','Ichalkaranji','Chandrapur','Parbhani','Bhiwandi','Panvel','Malegaon','Jalna','Ratnagiri','Satara','Wardha','Gondia','Yavatmal','Osmanabad','Buldhana','Hingoli','Washim','Beed','Alibag','Shirdi','Lonavala','Mahabaleshwar','Matheran'],
            'Manipur': ['Imphal','Thoubal','Bishnupur','Churachandpur','Kakching','Senapati','Ukhrul','Chandel','Jiribam','Tamenglong'],
            'Meghalaya': ['Shillong','Tura','Jowai','Nongstoin','Williamnagar','Baghmara','Ampati','Resubelpara','Mairang','Nongpoh'],
            'Mizoram': ['Aizawl','Lunglei','Saiha','Champhai','Kolasib','Serchhip','Lawngtlai','Mamit','Hnahthial','Saitual'],
            'Nagaland': ['Kohima','Dimapur','Mokokchung','Tuensang','Wokha','Zunheboto','Phek','Mon','Kiphire','Longleng'],
            'Odisha': ['Bhubaneswar','Cuttack','Rourkela','Brahmapur','Berhampur','Sambalpur','Puri','Balasore','Bhadrak','Baripada','Jharsuguda','Jeypore','Barbil','Angul','Dhenkanal','Kendujhar','Kendrapara','Phulbani','Rayagada','Koraput','Bolangir','Sundargarh','Paralakhemundi','Jajpur','Jagatsinghpur'],
            'Punjab': ['Ludhiana','Amritsar','Jalandhar','Patiala','Bathinda','Hoshiarpur','Mohali','Batala','Pathankot','Moga','Abohar','Malerkotla','Khanna','Phagwara','Muktsar','Barnala','Rajpura','Firozpur','Gurdaspur','Kapurthala','Sangrur','Fazilka','Ropar','Rupnagar','Nawanshahr'],
            'Rajasthan': ['Jaipur','Jodhpur','Kota','Bikaner','Ajmer','Udaipur','Bhilwara','Alwar','Bharatpur','Sikar','Sri Ganganagar','Sriganganagar','Pali','Barmer','Jhalawar','Tonk','Churu','Jhunjhunu','Nagaur','Sawai Madhopur','Beawar','Hanumangarh','Gangapur City','Kishangarh','Chittorgarh','Baran','Dholpur','Banswara','Dausa','Jalore','Bundi','Karauli','Dungarpur','Pratapgarh','Rajsamand','Pushkar','Mount Abu','Jaisalmer','Nathdwara','Neemrana'],
            'Sikkim': ['Gangtok','Namchi','Gyalshing','Mangan','Rangpo','Jorethang','Singtam','Nayabazar','Ravangla','Pelling'],
            'Tamil Nadu': ['Chennai','Madras','Coimbatore','Madurai','Tiruchirappalli','Trichy','Salem','Tirunelveli','Tiruppur','Ranipet','Erode','Vellore','Thoothukudi','Tuticorin','Dindigul','Thanjavur','Tanjore','Cuddalore','Kanchipuram','Ambattur','Avadi','Tambaram','Nagercoil','Hosur','Kumbakonam','Karur','Rajapalayam','Pudukkottai','Sivakasi','Namakkal','Virudhunagar','Pollachi','Ooty','Udhagamandalam','Kodaikanal','Chengalpattu','Villupuram','Nagapattinam','Ariyalur','Perambalur','Theni','Dharmapuri','Krishnagiri','Tiruvarur','Tiruvannamalai','Gudiyatham','Arakkonam','Tiruvottiyur','Pallavaram'],
            'Telangana': ['Hyderabad','Secunderabad','Warangal','Nizamabad','Khammam','Karimnagar','Ramagundam','Mahbubnagar','Nalgonda','Adilabad','Siddipet','Suryapet','Miryalaguda','Mancherial','Kothagudem','Bodhan','Narayanpet','Sangareddy','Medak','Jagtial','Peddapalli','Bhongir','Vikarabad','Wanaparthy','Gadwal','Nirmal','Nagarkurnool','Bhadradri','Mulugu','Yadadri'],
            'Tripura': ['Agartala','Udaipur','Dharmanagar','Kailasahar','Belonia','Ambassa','Khowai','Sonamura','Sabroom','Kumarghat'],
            'Uttar Pradesh': ['Lucknow','Kanpur','Ghaziabad','Agra','Meerut','Varanasi','Banaras','Allahabad','Prayagraj','Noida','Bareilly','Aligarh','Moradabad','Saharanpur','Gorakhpur','Firozabad','Jhansi','Muzaffarnagar','Mathura','Rampur','Shahjahanpur','Farrukhabad','Mau','Hapur','Etawah','Sambhal','Amroha','Hardoi','Azamgarh','Sitapur','Bahraich','Lakhimpur','Unnao','Rae Bareli','Sultanpur','Jaunpur','Bijnor','Bulandshahr','Orai','Ballia','Gonda','Deoria','Akbarpur','Banda','Fatehpur','Mainpuri','Etah','Badaun','Kannauj','Kasganj','Hathras','Greater Noida','Vrindavan','Ayodhya','Faizabad','Kushinagar'],
            'Uttarakhand': ['Dehradun','Haridwar','Roorkee','Haldwani','Rudrapur','Kashipur','Rishikesh','Kotdwar','Ramnagar','Pithoragarh','Almora','Nainital','Mussoorie','Bageshwar','Chamoli','Tehri','Uttarkashi','Champawat','Pauri','Rudraprayag'],
            'West Bengal': ['Kolkata','Calcutta','Howrah','Durgapur','Asansol','Siliguri','Maheshtala','Bardhaman','Burdwan','Kharagpur','Haldia','Bhatpara','Habra','Raiganj','Santipur','Balurghat','Krishnanagar','Bankura','Murshidabad','Barasat','Barrackpore','Purulia','Malda','English Bazar','Raniganj','Cooch Behar','Jalpaiguri','Darjeeling','Alipurduar','Bishnupur','Bolpur','Shantiniketan','Kalyani','Berhampore','Suri'],
            'Delhi': ['Delhi','New Delhi','South Delhi','North Delhi','East Delhi','West Delhi','Central Delhi','Dwarka','Rohini','Janakpuri','Pitampura','Shahdara','Laxmi Nagar','Preet Vihar','Mayur Vihar','Saket','Vasant Kunj','Greater Kailash','Nehru Place','Connaught Place','Karol Bagh','Paharganj','Lajpat Nagar','Hauz Khas'],
            'Chandigarh': ['Chandigarh','Manimajra'],
            'Puducherry': ['Puducherry','Pondicherry','Karaikal','Yanam','Mahe'],
            'Jammu and Kashmir': ['Srinagar','Jammu','Baramulla','Sopore','Anantnag','Udhampur','Kathua','Poonch','Rajouri','Kulgam','Bandipore','Kupwara','Pulwama','Shopian','Doda','Ramban','Reasi','Kishtwar','Samba','Ganderbal'],
            'Ladakh': ['Leh','Kargil'],
            'Andaman and Nicobar Islands': ['Port Blair'],
            'Lakshadweep': ['Kavaratti'],
            'Dadra and Nagar Haveli and Daman and Diu': ['Silvassa','Daman','Diu']
        };
        Object.keys(STATES).forEach(function(state) {
            STATES[state].forEach(function(city) {
                _canonicalCities[city.toLowerCase().trim()] = city;
            });
        });
    })();

    /**
     * Returns sorted array of all city names (for populating dropdowns).
     * Deduplicates aliases (e.g., "Mysore" and "Mysuru" both appear).
     * @returns {string[]}
     */
    function getCityList() {
        return Object.keys(_canonicalCities)
            .map(function(k) { return _canonicalCities[k]; })
            .sort(function(a, b) { return a.localeCompare(b); });
    }

    /**
     * Auto-fill state and country inputs based on city value.
     *
     * @param {HTMLElement} cityEl     - City input or select element
     * @param {HTMLElement} stateEl    - State input element (will be set readonly/editable)
     * @param {HTMLElement} countryEl  - Country input element (optional)
     * @param {HTMLElement} badgeEl    - Element to show status messages (optional)
     */
    function autoFill(cityEl, stateEl, countryEl, badgeEl) {
        if (!cityEl || !stateEl) return;

        var cityVal = (cityEl.value || '').trim();
        var result  = lookup(cityVal);

        if (result) {
            // Known city — auto-fill and lock
            stateEl.value    = result.state;
            stateEl.readOnly = true;
            stateEl.classList.add('city-state-autofilled');
            stateEl.classList.remove('city-state-unknown');

            if (countryEl) {
                countryEl.value    = result.country;
                countryEl.readOnly = true;
            }

            if (badgeEl) {
                badgeEl.innerHTML  = '<i class="bi bi-check-circle-fill text-success me-1"></i><span class="text-success">Auto-selected based on city</span>';
                badgeEl.style.display = '';
            }
        } else if (cityVal === '') {
            // Empty city — clear state
            stateEl.value    = '';
            stateEl.readOnly = false;
            stateEl.classList.remove('city-state-autofilled', 'city-state-unknown');

            if (countryEl) {
                countryEl.value    = 'India';
                countryEl.readOnly = false;
            }

            if (badgeEl) {
                badgeEl.style.display = 'none';
            }
        } else {
            // Unknown city — let user type state manually
            stateEl.readOnly = false;
            stateEl.classList.add('city-state-unknown');
            stateEl.classList.remove('city-state-autofilled');

            if (countryEl) {
                countryEl.value    = 'India';
                countryEl.readOnly = false;
            }

            if (badgeEl) {
                badgeEl.innerHTML  = '<i class="bi bi-exclamation-circle-fill text-warning me-1"></i><span class="text-warning">City not found — please select state manually</span>';
                badgeEl.style.display = '';
            }
        }
    }

    // Public surface
    return {
        lookup:      lookup,
        getCityList: getCityList,
        autoFill:    autoFill
    };

})();
