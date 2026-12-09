-- Generated from travel_packages_2026_2027_1.md. Run AFTER schema.sql.
-- WARNING: replaces the sample packages (and their departures/prices/itineraries). Existing booking_inquiries rows are kept but may point to removed packages.
USE `bryvelrisse_travel`;
SET NAMES utf8mb4;
ALTER TABLE packages
  ADD COLUMN IF NOT EXISTS region ENUM('international','domestic') NOT NULL DEFAULT 'international',
  ADD COLUMN IF NOT EXISTS airline VARCHAR(80) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS min_pax SMALLINT UNSIGNED DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS inclusions TEXT DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS exclusions TEXT DEFAULT NULL;
SET FOREIGN_KEY_CHECKS=0;
TRUNCATE package_departure_surcharges; TRUNCATE package_price_tiers; TRUNCATE package_itinerary_days;
TRUNCATE package_departures; TRUNCATE packages;
SET FOREIGN_KEY_CHECKS=1;

INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (1,'amore-tales-of-europe-20262027','Amore+ — Tales of Europe 2026–2027','Europe','Europe France · Switzerland · Liechtenstein · Germany · Austria · Italy · Vatican City Amore+ — Tales of Europe 2026–2027','France · Switzerland · Liechtenstein · Germany · Austria · Italy · Vatican City',11,NULL,1,'international',NULL,NULL,'Roundtrip airfare w/ check-in baggage
8 nights hotel accommodation (city limits)
Daily breakfast
Private coach
English-speaking tour guide
European tour manager
Filipino tour escort
Sightseeing and entrances as specified','Airline taxes
City taxes
Travel insurance
Visa assistance & fee
Tipping');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (1,1,'2026-10-25','2026-11-04','Clark',11,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (1,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (2,1,'2026-10-25','2026-11-04','Cebu',11,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (3,1,'2026-10-26','2026-11-05','Manila',11,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (3,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (4,1,'2026-10-27','2026-11-06','Davao',11,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (4,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (5,1,'2026-10-28','2026-11-07','Manila',11,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (6,1,'2026-11-18','2026-11-28','Davao',11,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (7,1,'2026-11-18','2026-11-28','Manila',11,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (8,1,'2026-11-23','2026-12-03','Manila',11,NULL,'Not labeled','full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (9,1,'2026-12-23','2027-01-02','Manila',11,NULL,'Not labeled','full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (10,1,'2027-03-23','2027-04-02','Manila',11,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (10,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (11,1,'2027-04-06','2027-04-16','Manila',11,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (11,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (12,1,'2027-04-22','2027-05-02','Clark',11,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (12,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (13,1,'2027-04-22','2027-05-02','Cebu',11,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (13,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (14,1,'2027-05-09','2027-05-19','Manila',11,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (14,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (15,1,'2027-05-17','2027-05-27','Davao',11,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (15,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (16,1,'2027-05-18','2027-05-28','Cebu',11,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (16,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (17,1,'2027-05-26','2027-06-05','Manila',11,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (17,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (18,1,'2027-06-04','2027-06-14','Manila',11,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (18,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (1,'Group rate','40+ pax',2888.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (1,'Group rate','35+ pax',2988.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (1,'Group rate','30+ pax',3088.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (1,'Group rate','25+ pax',3188.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (1,'Group rate','20+ pax',3288.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (1,1,'Day 1','Manila / Davao / Clark / Cebu → Rome',NULL,'Meals: Meals on board; Assembly at the airport; Departure from Manila, Davao, Clark, or Cebu');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (1,2,'Day 2','Rome',NULL,'Meals: Meals on board; Arrival in Rome; Photo stop at Colosseum; Pass by Roman Forum');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (1,3,'Day 3','Rome',NULL,'Meals: Breakfast; Entrance at Vatican Museum; Photo stop at Piazza Navona or Pantheon, Trevi Fountain, Spanish Steps');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (1,4,'Day 4','Rome · Pisa · Venice',NULL,'Meals: Breakfast; Proceed to Pisa; Visit the Leaning Tower of Pisa, Piazza Del Duomo (Pisa), Pisa Baptistery; Transfer to Venice');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (1,5,'Day 5','Venice · Innsbruck',NULL,'Meals: Breakfast; Proceed to Venice Island; Visit St. Mark''s Square, St. Mark''s Cathedral, Clock Tower & Bridge of Sighs, Doge Palace; Transfer to Innsbruck');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (1,6,'Day 6','Innsbruck · Vaduz · Lucerne',NULL,'Meals: Breakfast; Enjoy Innsbruck City Tour; Visit Golden Roof & Hofburg Palace; Pass by Vaduz, Liechtenstein; Proceed to Lucerne');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (1,7,'Day 7','Lucerne · Freiburg',NULL,'Meals: Breakfast; Enjoy Eiger Express to Jungfraujoch (Top of Europe); Proceed to Freiburg');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (1,8,'Day 8','Freiburg · Strasbourg · Paris (now 2 nights in Paris!)',NULL,'Meals: Breakfast; Enjoy Freiburg Walking City Tour; Proceed to Strasbourg; Enjoy Strasbourg Walking City Tour; Visit Cathedral, Barrage Vauban, Petite France; Proceed to Paris');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (1,9,'Day 9','Paris (now 2 nights in Paris!)',NULL,'Meals: Breakfast; Enjoy Seine Night Cruise by Bateaux Mouches; Visit Galeries Lafayette; Enjoy Paris City Tour; Photo stops: Arc de Triomphe, Louvre Museum, Eiffel Tower or Trocadéro, Notre Dame Cathedral');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (1,10,'Day 10&11','Paris → Manila / Davao / Clark / Cebu',NULL,'Meals: Breakfast + Meals on board; Photo stop at Basilique du Sacré-Cœur de Montmartre; Visit La Vallée Village; Transfer to airport; Departure from Paris; Arrival in Manila, Davao, Clark, or Cebu');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (2,'bellissima-tales-of-europe-20262027','Bellissima+ — Tales of Europe 2026–2027','Europe','Europe Bellissima+ — Tales of Europe 2026–2027','Airline: Emirates',13,10,1,'international','Emirates',NULL,'Roundtrip Airfare w/ Check-in Baggage
10 Nights Hotel Accommodation
Daily Breakfast
Private Coach
English-Speaking Tour Guide
European Tour Manager
Filipino Tour Escort
Sightseeings and Entrances as specified','Airline Taxes
City Taxes
Travel Insurance
Visa Assistance & Fee
Tipping');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (19,2,'2026-10-27','2026-11-08','Manila',13,10,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (20,2,'2026-12-26','2027-01-07','Manila',13,10,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (20,1,'Departure surcharge',200.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (21,2,'2027-04-02','2027-04-13','Manila',13,10,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (22,2,'2027-04-19','2027-05-01','Manila',13,10,NULL,'available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (2,'Group rate','40+ pax',3288.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (2,'Group rate','35+ pax',3388.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (2,'Group rate','30+ pax',3488.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (2,'Group rate','25+ pax',3588.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (2,'Group rate','20+ pax',3688.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (2,1,'Day 1&2','Manila · Milan','Meals on board','Departure from Manila; Arrival in Milan; Visit Duomo di Milano, Sforza Castle, & Galleria Vittorio Emanuele II');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (2,2,'Day 3','Milan · Como · Interlaken','Breakfast','Proceed to Como; Enjoy the view of Lake Como; Photo stop at the following: Como Cathedral, Gardens of the Palatial Villa Olmo, Monumento Le Mani; Proceed to Interlaken; Photo stop at Interlaken Monastery & Castle');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (2,3,'Day 4','Interlaken · Col du Pillon · Lucerne','Breakfast','Photo stop at Iseltwald; Proceed to Glacier 3000; Proceed to Lucerne');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (2,4,'Day 5','Lucerne · Frankfurt','Breakfast','Enjoy Lucerne City Tour; Visit the following: Chapel Bridge, Old Town, Lion Monument; Enjoy free time shopping; Proceed to Frankfurt');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (2,5,'Day 6','Frankfurt · Cologne','Breakfast','Enjoy Frankfurt City Tour; Photo stop at the following: Römerberg Old Town Square, Frankfurt Cathedral, Goethe House, Zeil Shopping Street, St. Paul''s Church, Eisener Steg; Enjoy free time shopping; Proceed to Cologne');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (2,6,'Day 7','Cologne · Amsterdam','Breakfast','Visit Old Town & Cologne Cathedral; Proceed to Amsterdam; Enjoy Amsterdam City Tour; Visit Floating Flower Market & Museum Square');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (2,7,'Day 8','Amsterdam · Lisse','Breakfast','Enjoy Canal Cruise; Visit House of Gassan (Diamonds, watches, and jewelry); Visit Volendam; Proceed to Zaanse Schans; Visit Catharina Hoeve Cheese Farm; Sightsee Paintmill De Kat; Enjoy Zaanse Schans Clog Workshop');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (2,8,'Day 9','Amsterdam · Brussels · Luxembourg','Breakfast','Proceed to Brussels; Enjoy Brussels City Tour; Photo stop at the following: Atomium, Grand-Place, Manneken Pis, Royal Palace of Brussels, St. Michael & St. Gudula Cathedral, Brussels City Museum; Proceed to Luxembourg');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (2,9,'Day 10','Luxembourg · Paris','Breakfast','Enjoy Luxembourg City Tour; Photo stop at the following: Grand Ducal Palace, Notre Dame Cathedral, Pfaffenthal Lift; Transfer to Paris');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (2,10,'Day 11','Paris','Breakfast','Enjoy Paris City Tour; Photo stop at the following: Eiffel Tower, Arc de Triomphe, Champ Elysées, Place de la Concorde; Enjoy Seine River Cruise; Enjoy free time for shopping at Galeries Lafayette');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (2,11,'Day 12','Paris','Breakfast','Enjoy free time shopping & exploring at Montmartre & La Vallee Village; Transfer to airport; Departure from Paris');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (2,12,'Day 13','Manila','Breakfast + Meals on board','Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (3,'cadabra-secrets-of-central-asia-2027','CADABRA: Secrets of Central Asia 2027','Central Asia','Central Asia Kyrgyzstan · Kazakhstan · Tajikistan · Uzbekistan · Turkmenistan CADABRA: Secrets of Central Asia 2027','Kyrgyzstan · Kazakhstan · Tajikistan · Uzbekistan · Turkmenistan. Airline: Turkish Airlines',19,NULL,1,'international','Turkish Airlines',NULL,'Roundtrip Airfare via Turkish Airlines
International Flight (Almaty to Dushanbe)
Domestic Flight (Türkmenabat to Ashgabat)
Domestic Train in Uzbekistan
Check-in Baggage w/ Hand Carry
4-Star Hotel Accommodation (Based on TWN/DBL)
Early check-in on the first day
Full Board Meals
Daily bottled water (1 per person)
Fully Loaded Tours
Private Coach
English-Speaking Guide
Filipino Tour Escort','Airline Taxes
Tipping
Visa Fee
Travel Insurance');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (23,3,'2027-04-10','2027-04-28','Manila',19,NULL,NULL,'available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (3,'Group rate','40+ pax',5588.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (3,'Group rate','35+ pax',5688.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (3,'Group rate','30+ pax',5888.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (3,'Group rate','25+ pax',6188.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (3,'Group rate','20+ pax',6488.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (3,'Group rate','15+ pax',6788.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,1,'Day 1&2','Manila','Meals on board','Departure from Manila');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,2,'Day 3','Bishkek','Breakfast + Lunch + Dinner','Arrival in Manas Airport; Bishkek City Tour; Ala-Too Square; Oak Park; Ala Archa National Park');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,3,'Day 4','Bishkek','Breakfast + Lunch + Dinner','Visit Osh Bazaar; free time for shopping');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,4,'Day 5','Bishkek – Burana','Breakfast + Lunch + Dinner','Issyk Kul Lake; Burana Tower; Kyzyl Tuu');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,5,'Day 6','Bokonbaevo – Karakol','Breakfast + Lunch + Dinner','Discover Kyrgyz Culture (hunting demonstration); Jety Oguz Gorge; proceed to Karakol; Dungan Mosque & Orthodox Church');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,6,'Day 7','Tepke – Karakol','Breakfast + Lunch + Dinner','Transfer to Tepke; Reina Kench; Kok Boru (National Horse Game); proceed to Karakol');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,7,'Day 8','Karakol – Saty','Breakfast + Lunch + Dinner','Departure for Kegen Border; Kolsay Lake & Kaindy Lake; proceed to Saty');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,8,'Day 9','Charyn – Almaty','Breakfast + Lunch + Dinner','Grand Canyon & Valley of Castles; proceed to Almaty');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,9,'Day 10','Almaty','Breakfast + Lunch + Dinner','Medeo Gorge; cable car ride to Shymbulak Ski Resort; return to Almaty; journey to Kok Tobe Hill by cable car');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,10,'Day 11','Dushanbe','Breakfast + Lunch + Dinner','Departure from Almaty; arrival in Dushanbe; explore Dushanbe; Rudaki Park, City Center, Flagpole, & Ismail Somoni Monument');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,11,'Day 12','Penjikent','Breakfast + Lunch + Dinner','National Museum of Tajikistan; proceed to Penjikent; pass by Varzob Gorge, Anzob Pass, Zeravshan Valley; Iskanderkul Lake, Ayni District, Old Central Market, Rudaki Historical Museum');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,12,'Day 13','Penjikent – Samarkand','Breakfast + Lunch + Dinner','Sarazm Excavations (UNESCO World Heritage Site); arrival in Jartepo Border; free time in Uzbekistan');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,13,'Day 14','Samarkand – Bukhara','Breakfast + Lunch + Dinner','Guri Amir Mausoleum, Registan Square; Bibi Khanum Mosque, Siab Bazaar, Shahi Zinda Complex');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,14,'Day 15','Bukhara','Breakfast + Lunch + Dinner','Samani Mausoleum, Chashma-Ayub Mausoleum, Boloi Hauz Mosque, Ark Fortress, Poi Kalon; Labi Hauz Complex, Kukaldash Madrasah, Tim Abdulla Khan Trading Dome');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,15,'Day 16','Bukhara – Farap','Breakfast + Lunch + Dinner','Transfer to Farap Border & airport; arrival in Ashgabat');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,16,'Day 17','Ashgabat','Breakfast + Lunch + Dinner','Explore Ashgabat city (White Marbled City); Park of Independence, Arch of Neutrality, Wedding Palace, Constitution Monument, Ferris Wheel, & WWII Monuments; Darvaza Burning Gas Crater (The Gates of Hell)');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,17,'Day 18','Ashgabat','Breakfast + Lunch + Dinner','National Museum of History & Ethnography, Sanctuary of Parthian Kings, & Turkmenbashi Ruhi Mosque and Mausoleum; Gulistan Bazaar; Horse Stable to see Akhal-Teke Horses; transfer to airport; departure from Ashgabat');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (3,18,'Day 19','Manila','Meals on board','Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (4,'eucharist-pilgrimage-of-eastern-europe-2027','Eucharist Pilgrimage of Eastern Europe 2027','Eastern Europe','Eastern Europe Austria · Slovenia · Croatia · Bosnia and Herzegovina · Hungary · Poland · Czech Republic Eucharist Pilgrimage of Eastern Europe 2027','Austria · Slovenia · Croatia · Bosnia and Herzegovina · Hungary · Poland · Czech Republic. Airline: Qatar Airways',18,15,1,'international','Qatar Airways',20,'Roundtrip international airfare via Qatar Airways
25 KG check-in baggage with 7 KG hand carry
15 nights hotel accommodation in 4-star hotels
Meals as specified
Fully loaded tours
Private coach
Sightseeing and entrances as specified
English-speaking tour guide
European tour manager
Filipino tour escort
Pilgrimage chaplain','Airline taxes
Travel insurance
Visa fee
Tipping
Hotel/city taxes');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (24,4,'2027-05-11','2027-05-28','Manila',18,15,NULL,'available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (4,'Group rate','40+ pax',4288.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (4,'Group rate','35+ pax',4488.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (4,'Group rate','30+ pax',4788.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (4,'Group rate','25+ pax',4988.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (4,'Group rate','20+ pax',5488.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,1,'Day 1','Manila','On board','Departure from Manila');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,2,'Day 2','Vienna','On board + Dinner','Arrival in Vienna; Visit St. Peter''s Church; Check-in at hotel; Attend Mass at St. Peter''s Church');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,3,'Day 3','Vienna – Mariazell – Vienna','Breakfast + Dinner','Visit Mariazell Basilica; Return to Vienna; Proceed to Schönbrunn Palace; Photo stop: Old Town, Opera House, Hofburg, Ring Road; Attend Mass at Mariazell Basilica');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,4,'Day 4','Vienna – Bled – Ljubljana','Breakfast + Dinner','Transfer to Bled; Guided Tour of Lake Bled; Pletna Boat Ride to Bled Island; Visit St. Mary''s Church on the Island; Proceed to Ljubljana; Ljubljana City Tour; Photo stop: Farmer''s Market, Town Hall, Ljubljana Cathedral, Three Bridges, National Library, Prešeren Square');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,5,'Day 5','Ljubljana – Marija Bistrica – Zagreb','Breakfast + Dinner','Visit Marija Bistrica Shrine, home to the Black Madonna of Bistrica; Continue to Zagreb; Zagreb City Tour; Photo stop: Stone Gate, Parliament, Zagreb Mosque; Visit St. Mark''s Church; Attend Mass at Shrine Basilica Marija Bistrica');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,6,'Day 6','Zagreb – Medjugorje (2 nights in Medjugorje)','Breakfast + Dinner','Transfer to Medjugorje; Visit St. James Church; Attend Mass at St. James Church');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,7,'Day 7','Medjugorje','Breakfast + Dinner','Proceed to Apparition Hill; Pilgrimage walk and prayer at Apparition Hill; Afternoon Medjugorje City Tour; Visit: Prayer Area and Outdoor Altar, Statue of the Risen Christ, Confessional Area, Religious Souvenir Shops');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,8,'Day 8','Medjugorje – Mostar – Sarajevo','Breakfast + Dinner','Transfer to Bosnia; Enjoy Mostar City Tour; Photo stop: Stari Most (Old Bridge), Old Bazaar; Visit Turkish House & Koski Mehmed Pasha Mosque; Transfer to Sarajevo; Visit War Museum Tunnel (Tunnel of Hope); Enjoy Sarajevo City Tour; Photo stop: Sarajevo Old Town Eternal Flame, Bey''s Mosque, Oriental Bazaar, Turkish House, City Hall, Baščaršija, Gazi Husrev-beg Mosque; Visit Sarajevo Cathedral');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,9,'Day 9','Sarajevo – Osijek','Breakfast + Dinner','Stop at Osijek en route to Budapest; Visit the Shrine of Our Lady of Osijek (if time permits); Attend Mass at Shrine of Our Lady of Osijek');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,10,'Day 10','Osijek – Budapest','Breakfast + Dinner','Arrival in Budapest; Enjoy Budapest City Tour; Photo stop: Buda Castle, Matthias Church, Heroes'' Square, Citadel on Mount Gellért, The Ornate Parliament, Chain Bridge, Great Market Hall, Danube Promenade; Visit Fisherman''s Bastion & St. Stephen''s Basilica; Enjoy Danube River Cruise; Enjoy free time');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,11,'Day 11','Budapest – Wadowice – Krakow','Breakfast + Dinner','Proceed to Slovakia; Enjoy Panoramic Tour; Pass by: Historic Town Center, SNP Square, other notable landmarks; Continue to Wadowice; Visit Family Home of John Paul II Museum; Transfer to Krakow');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,12,'Day 12','Krakow – Łagiewniki – Częstochowa – Krakow','Breakfast + Dinner','Proceed to Łagiewniki; Walk to the following pilgrimage sites: Sanctuary of Divine Mercy, Congregation of the Sisters of Our Lady of Mercy, Sanctuary of Saint John Paul II; Continue to Krakow Old Town; Photo stop: Wawel Royal Castle, Main Market Square, St. Mary''s Basilica; Transfer to Częstochowa; Visit the Black Madonna of Częstochowa at the Jasna Góra Monastery; Transfer back to Krakow; Attend Mass at Jasna Góra Monastery');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,13,'Day 13','Krakow – Wieliczka – Oświęcim – Krakow','Breakfast + Dinner','Proceed to Wieliczka; Enjoy Guided Underground Tour of the Wieliczka Salt Mine; Continue to Auschwitz and visit Auschwitz-Birkenau Memorial and Museum; Transfer back to Krakow');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,14,'Day 14','Krakow – Katowice – Brno','Breakfast + Dinner','Transfer to Katowice; Visit the following pilgrimage sites: Cathedral of Christ the King, St. Michael the Archangel; Enjoy Katowice City Tour; Photo stop: Silesian Museum, Kościuszko Park, Museum of the History of Katowice, Silesian Insurgents Monument, St. Mary''s Church, Silesian Parliament; Proceed to Brno');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,15,'Day 15','Brno – Prague','Breakfast + Dinner','Explore Brno; Stop at České Budějovice; Continue to Prague; Enjoy free time upon arrival');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,16,'Day 16','Prague','Breakfast + Dinner','Enjoy Prague City Tour; Photo stop: Old Town, National Museum, Charles Bridge, Astronomical Clock, The Jewish Quarter; Visit Prague Castle; Visit St. Vitus Cathedral');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,17,'Day 17','Prague','Breakfast + Meals on board','Transfer to airport; Departure from Prague');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (4,18,'Day 18','Manila',NULL,'Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (5,'hail-holy-queen-tales-of-europe-20262027','Hail, Holy Queen: Tales of Europe 2026–2027','Europe','Europe Italy • France • Spain • Portugal Hail, Holy Queen: Tales of Europe 2026–2027','Italy • France • Spain • Portugal. Airline: Emirates',17,NULL,1,'international','Emirates',NULL,'Roundtrip airfare via Emirates
Check-in baggage with hand carry
15 nights hotel accommodation
Meals as specified
Fully loaded tours
Private coach
Sightseeing and entrances as specified
English-speaking tour guide as specified
European Tour Manager
Filipino Tour Escort
Pilgrimage Chaplain','Travel insurance (up to 59 y/o only)
Tipping
Airline taxes
Hotel / city taxes
Visa fee');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (25,5,'2026-09-08','2026-09-24','Manila',17,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (26,5,'2027-03-22','2027-04-08','Manila',17,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (26,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (5,'Group rate','40+ pax',4588.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (5,'Group rate','35+ pax',4788.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (5,'Group rate','30+ pax',4988.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (5,'Group rate','25+ pax',5188.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (5,'Group rate','20+ pax',5588.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,1,'Day 1','Manila • Rome','Meals on board + Dinner','Departure from Manila; Arrival in Rome; Enjoy Rome City Tour; Visit: Basilica of St. John in Lateran, Basilica of St. Mary Major, Basilica of St. Paul Outside the Walls, Scala Santa, Basilica of Santa Croce in Gerusalemme');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,2,'Day 2','Rome • Vatican City • Rome','Breakfast + Dinner','Transfer to Vatican City; Attend a Papal Audience; Visit: Vatican City, Sistine Chapel, St. Peter''s Basilica; Photo stop: Trevi Fountain, Spanish Steps');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,3,'Day 3','Rome • San Giovanni Rotondo','Breakfast + Dinner','Proceed to San Giovanni Rotondo; Visit Sanctuary of Saint Mary Our Lady of Grace (incl. Shrine of Padre Pio); Attend a Private Mass at Saint Mary Our Lady of Grace');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,4,'Day 4','San Giovanni Rotondo • Lanciano • Assisi','Breakfast + Dinner','Transfer to Lanciano; Visit Santuario del Miracolo Eucaristico; Attend a Private Mass at Santuario del Miracolo Eucaristico; Proceed to Assisi');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,5,'Day 5','Assisi • Florence','Breakfast + Dinner','Enjoy Assisi City Tour; Visit Basilica of St. Francis; Attend a Private Mass at Basilica of St. Francis; Proceed to Florence; Enjoy Florence City Tour');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,6,'Day 6','Florence • Pisa • Genoa','Breakfast + Dinner','Transfer to Pisa; Visit Leaning Tower of Pisa & Piazza dei Miracoli; Proceed to Genoa');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,7,'Day 7','Genoa • Monaco • Monte Carlo • Nice','Breakfast + Dinner','Transfer to Monaco; Visit Monaco Old Town & Prince''s Palace (outside); Proceed to Monte Carlo; Visit Casino de Monte-Carlo (outside); Transfer to Nice; Enjoy Nice Sightseeing Tour');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,8,'Day 8','Nice • Cannes • Marseille • Avignon','Breakfast + Dinner','Proceed to Cannes; Photo stop along Promenade; Proceed to Marseille; Visit Basilique Notre Dame de la Garde; Transfer to Avignon; Enjoy Avignon City Tour');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,9,'Day 9','Avignon • Nevers','Breakfast + Dinner','Transfer to Nevers; Visit Convent of Saint Gildard; Attend a Mass or Devotion at Convent of Saint Gildard');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,10,'Day 10','Nevers • Paris','Breakfast + Dinner','Proceed to Paris; Enjoy Paris City Tour; Enjoy free time');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,11,'Day 11','Paris','Breakfast + Dinner','Enjoy Paris City Tour; Visit: Arc de Triomphe, Champs-Élysées, Place de la Concorde, Place Vendôme, Palais Garnier, Notre-Dame Cathedral; Photo stop at Trocadéro Gardens or Champ de Mars; Enjoy free time');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,12,'Day 12','Paris • Lourdes','Breakfast + Dinner','Transfer to Montparnasse Station; Take a TGV Train to Lourdes; Enjoy free time');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,13,'Day 13','Lourdes','Breakfast + Dinner','Enjoy Lourdes City Tour; Visit: Sanctuary of Our Lady of Lourdes, Musée Sainte-Bernadette, Basilica of St. Pius X, Lourdes Baths; Join candlelight procession in the evening (optional); Attend a Private Mass at Basilica of St. Pius X');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,14,'Day 14','Lourdes • Zaragoza • Madrid','Breakfast + Dinner','Proceed to Zaragoza; Photo stop at Basilica of Our Lady of the Pillar; Transfer to Madrid');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,15,'Day 15','Madrid • Ávila • Fatima','Breakfast + Dinner','Enjoy Madrid Sightseeing Tour; Transfer to Ávila; Photo stop at Medieval Walled City; Proceed to Fatima');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,16,'Day 16','Fatima • Lisbon','Breakfast + Meals on board','Enjoy Fatima City Tour; Visit: Sanctuary of Our Lady of Fátima, Chapel of the Apparitions, Aljustrel, Basilica of Our Lady of the Rosary, Basilica of the Holy Trinity; Proceed to Lisbon; Enjoy free time or photo stop at: Belém District, Jerónimos Monastery, Belém Tower, Monument to the Discoveries; Transfer to airport');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (5,17,'Day 17','Manila','Meals on board','Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (6,'heartfelt-korea-winter-20262027-out-manila','Heartfelt Korea – Winter 2026–2027 (Out Manila)','South Korea','South Korea Heartfelt Korea – Winter 2026–2027 (Out Manila)',NULL,6,4,1,'international',NULL,NULL,'Roundtrip airfare via Cebu Pacific
4 nights hotel accommodation (based on TWN/TRP)
7 kg hand carry
Transfers & tours via private coach
Meals as specified (4B–4L–4D)
Fully loaded tours
English-speaking tour guide
Filipino tour escort
Heartfelt Korea Experience','Tipping
PH travel tax
Travel insurance
Korean visa
Check-in baggage');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (27,6,'2026-12-03','2026-12-08','Manila',6,4,'price not legible','full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (28,6,'2026-12-05','2026-12-10','Manila',6,4,'price not legible','full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (29,6,'2026-12-07','2026-12-12','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (30,6,'2026-12-15','2026-12-20','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (31,6,'2026-12-20','2026-12-25','Manila',6,4,'price not legible','full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (32,6,'2026-12-25','2026-12-30','Manila',6,4,'price not legible','full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (33,6,'2026-12-27','2027-01-01','Manila',6,4,'price not legible','full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (34,6,'2026-12-31','2027-01-05','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (35,6,'2027-01-02','2027-01-07','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (36,6,'2027-01-03','2027-01-08','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (37,6,'2027-01-04','2027-01-09','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (38,6,'2027-01-07','2027-01-12','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (39,6,'2027-01-09','2027-01-14','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (40,6,'2027-01-12','2027-01-17','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (41,6,'2027-01-14','2027-01-19','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (42,6,'2027-01-15','2027-01-20','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (43,6,'2027-01-17','2027-01-22','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (44,6,'2027-01-19','2027-01-24','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (45,6,'2027-01-20','2027-01-25','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (46,6,'2027-01-21','2027-01-26','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (47,6,'2027-01-26','2027-01-31','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (48,6,'2027-01-27','2027-02-01','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (49,6,'2027-01-28','2027-02-02','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (50,6,'2027-01-29','2027-02-03','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (51,6,'2027-02-03','2027-02-08','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (52,6,'2027-02-04','2027-02-09','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (53,6,'2027-02-05','2027-02-10','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (54,6,'2027-02-09','2027-02-14','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (55,6,'2027-02-10','2027-02-15','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (56,6,'2027-02-11','2027-02-16','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (57,6,'2027-02-12','2027-02-17','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (58,6,'2027-02-13','2027-02-18','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (59,6,'2027-02-24','2027-03-01','Manila',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (60,6,'2027-02-26','2027-03-03','Manila',6,4,NULL,'available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (6,'Starting price',NULL,37888.0,'PHP','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (6,1,'Day 1','Lunch, Dinner',NULL,'Departure from Manila; Arrival at Incheon Airport; Visit Dumulmeori Park; Visit Nami Island; Transfer to hotel');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (6,2,'Day 2','Breakfast, Lunch, Dinner',NULL,'Enjoy Half-day Ski Experience; Optional: Ski Equipment & Ski Suit; Visit COEX Mall with Starfield Library; Visit Lotte World');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (6,3,'Day 3','Breakfast, Dinner',NULL,'Visit Korea Seaweed Museum with Hanbok Wearing Experience and Gimbap Making Experience; Visit N Seoul Tower with Love Padlock Wall (No lift!)');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (6,4,'Day 4','Breakfast, Lunch',NULL,'Visit National Ginseng Gallery; Visit Cosmetic Shop; Visit Ikseondong Hanok Village (NEW!); Visit Hongdae Picasso Street; Enjoy Painter''s Hero Show');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (6,5,'Day 5','Breakfast, Lunch, Dinner',NULL,'Visit Gyeongbokgung Royal Palace; Pass by Sarangchae Blue House Museum; Visit Red Pine Gallery & Amethyst Factory; Free time at Myeongdong Street, Duty Free Shop, Local Cookie and Souvenir Shop; Transfer to airport');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (6,6,'Day 6','(No meals)',NULL,'Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (7,'himalaya-untold-stories-of-bhutan-nepal-2027','Himalaya: Untold Stories of Bhutan & Nepal (2027)','Bhutan & Nepal','Bhutan & Nepal Himalaya: Untold Stories of Bhutan & Nepal (2027)',NULL,12,3,1,'international',NULL,NULL,'Roundtrip International Airfare
5 International Flights
Hand Carry w/ Check-in Baggage
3 Nights in Nepal
7 Nights in Bhutan
Fully Loaded Tours
Full Board Meals
Private Coach
English-Speaking Tour Guide
Filipino Tour Escort
E-Visa (Bhutan)
Mandatory Sustainable Development Fee ($700)','Airline Taxes
Travel Insurance
Tipping
Entry Visa Fee (Nepal)');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (61,7,'2027-05-19','2027-05-30','Manila',12,3,NULL,'available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (7,'Group rate','20+ pax',4888.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (7,'Group rate','15+ pax',4988.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (7,'Group rate','10+ pax',5088.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (7,1,'Day 1','Manila – Kathmandu','Meals on board + Dinner','Departure from Manila; Arrival in Nepal; Enjoy Welcome Dinner');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (7,2,'Day 2','Kathmandu – Nagarkot','Breakfast + Lunch + Dinner','Enjoy Kathmandu City Tour; Visit Pashupatinath Temple & Boudhanath Stupa; Enjoy Afternoon Scenic Drive to Nagarkot; Arrival in Nagarkot; Enjoy Village Excursion');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (7,3,'Day 3','Nagarkot – Kathmandu','Breakfast + Lunch + Dinner','Sightsee Sunrise & Himalayas Panoramic View from Nagarkot View Tower; Visit Bhaktapur Durbar Square (UNESCO Heritage Site); Return to Kathmandu');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (7,4,'Day 4','Kathmandu – Paro – Thimphu','Breakfast + Lunch + Dinner','Transfer to airport; Departure from Nepal; Arrival in Bhutan; Transfer to Thimphu; Enjoy Thimphu Valley Tour; Join Circumambulation in the National Memorial Chorten; Visit Tashiichho Dzong');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (7,5,'Day 5','Thimphu','Breakfast + Lunch + Dinner','Enjoy Thimphu Valley Tour; Sightsee Thimphu Panoramic View from Buddha Dordenma; Visit Jungshi Paper Factory, Centenary Farmers Market & Royal Textile Academy');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (7,6,'Day 6','Thimphu – Phobjikha','Breakfast + Lunch + Dinner','Drive to Phobjikha Valley; Photo stop at Dochula Pass; Enjoy hike to Chimi Lhakhang; Arrival at Phobjikha Valley; Sightsee Endangered Black-necked Crane');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (7,7,'Day 7','Phobjikha','Breakfast + Lunch + Dinner','Visit Gangtey Goemba Monastery; Visit Gangtey Nature Trail; Visit Black Necked Crane Information Centre');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (7,8,'Day 8','Phobjikha – Punakha','Breakfast + Lunch + Dinner','Drive to Punakha Valley; Visit Pungthang Dewachen Phodrang; Walk along the Longest Suspension Bridge across Pho Chu River');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (7,9,'Day 9','Punakha – Paro','Breakfast + Lunch + Dinner','Hike to Khamsum Yulley Namgyal Chorten; Transfer to Paro Valley; Enjoy free time in Paro Town');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (7,10,'Day 10','Paro','Breakfast + Lunch + Dinner','Proceed to Tiger''s Nest Base; Visit Taktsang Monastery or Tiger''s Nest; Enjoy shopping at Paro Town');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (7,11,'Day 11','Paro – Manila','Breakfast + Meals on board','Transfer to airport for departure; Departure from Bhutan');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (7,12,'Day 12','Manila','Meals on board','Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (8,'karibu-welcome-kenya-tanzania-2027','KARIBU (Welcome) — Kenya & Tanzania 2027','Kenya & Tanzania','Kenya & Tanzania Nairobi • Amboseli • Masai Mara • Serengeti • Ngorongoro KARIBU (Welcome) — Kenya & Tanzania 2027','Nairobi • Amboseli • Masai Mara • Serengeti • Ngorongoro. Airline: Qatar Airways',12,9,1,'international','Qatar Airways',NULL,'Roundtrip airfare via Qatar Airways
Check-in baggage with hand carry
9 nights hotel accommodation in Comfort Class or Premium Choice
Private coach
Full board meals
Fully loaded tours
English-speaking guide
Sightseeing & entrances as per itinerary
Filipino tour escort','Travel insurance
Visa fee
Tipping
Airline taxes');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (62,8,'2027-07-16','2027-07-27','Manila',12,9,'12 days / 9 nights hotel','available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (8,'Comfort Class',NULL,8588.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (8,'Premium Choice',NULL,9888.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (8,1,'Day 1','Manila → Nairobi','Departure from Manila','Meals on board');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (8,2,'Day 2','Nairobi','Arrival in Nairobi; visit Giraffe Centre','Dinner');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (8,3,'Day 3','Nairobi → Amboseli','Proceed to Amboseli; visit Amboseli National Park; 4x4 afternoon game drive; sig','Breakfast, Lunch, Dinner');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (8,4,'Day 4','Amboseli → Lake Naivasha','Proceed to Lake Naivasha; boat ride to Crescent Island','Breakfast, Lunch, Dinner');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (8,5,'Day 5','Lake Naivasha → Masai Mara','Depart Lake Naivasha; proceed to Masai Mara National Reserve; 4x4 afternoon game','Breakfast, Lunch, Dinner');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (8,6,'Day 6','Masai Mara','Balloon safari ride (optional); full-day 4x4 game drive; visit Maasai Homestead ','Breakfast, Lunch, Dinner');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (8,7,'Day 7','Masai Mara → Serengeti','Transfer to Tanzania through Isebania Border; proceed to Central Serengeti','Breakfast, Lunch, Dinner');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (8,8,'Day 8','Serengeti','Full-day 4x4 game drive at Serengeti National Park','Breakfast, Lunch, Dinner');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (8,9,'Day 9','Serengeti','Full-day 4x4 game drive at Serengeti National Park','Breakfast, Lunch, Dinner');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (8,10,'Day 10','Serengeti → Ngorongoro','Depart Serengeti National Park enroute to Ngorongoro Conservancy; proceed to Ngo','Breakfast, Lunch, Dinner');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (8,11,'Day 11','Ngorongoro → Kilimanjaro','Transfer to Kilimanjaro Airport; stopover to learn about Tanzanite; departure fr','Breakfast, Lunch, Meals on board');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (8,12,'Day 12','Manila','Arrival in Manila','Meals on board');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (9,'betcha-by-bali-wow-20262027','Betcha by Bali WOW 2026–2027','Bali, Indonesia','Bali, Indonesia Betcha by Bali WOW 2026–2027','Airline: Cebu Pacific',5,3,1,'international','Cebu Pacific',NULL,'Roundtrip airfare via Cebu Pacific
7 KG hand carry
Full board meals (3B-3L-3D)
3 nights hotel accommodation (based on TWN/TRP sharing)
Private coach
Fully loaded tours
English-speaking guide
Filipino tour escort','PH travel tax
Tipping
Travel insurance
Check-in baggage
Tourism tax');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (63,9,'2026-09-18','2026-09-22','Manila',5,3,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (64,9,'2026-10-23','2026-10-27','Manila',5,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (64,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (65,9,'2026-11-01','2026-11-05','Manila',5,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (65,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (66,9,'2026-12-22','2026-12-26','Manila',5,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (66,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (67,9,'2026-12-27','2026-12-31','Manila',5,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (67,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (68,9,'2027-01-08','2027-01-12','Manila',5,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (68,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (69,9,'2027-02-11','2027-02-15','Manila',5,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (69,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (70,9,'2027-03-23','2027-03-27','Manila',5,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (70,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (71,9,'2027-04-16','2027-04-20','Manila',5,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (71,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (72,9,'2027-05-07','2027-05-11','Manila',5,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (72,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (73,9,'2027-06-08','2027-06-12','Manila',5,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (73,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (9,'Starting price',NULL,32888.0,'PHP','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (9,1,'Day 1',NULL,'Lunch + Dinner','Departure from Manila; Arrival in Bali; Visit Garuda Wisnu Kencana; Visit Coffee Factory');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (9,2,'Day 2',NULL,'Breakfast + Lunch + Dinner','Visit UC Silver; Visit Tampaksiring; Visit Kintamani; Visit Ubud Rice Terrace; Visit Ubud Palace: Puri Saren Agung; Visit Ubud Market');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (9,3,'Day 3','Free & Easy!','Breakfast','Discover scenic views; Enjoy walking around nearby spots; Enjoy shopping at nearby markets');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (9,4,'Day 4',NULL,'Breakfast + Lunch + Dinner','Visit Mengwi Royal Temple; Visit Ulun Danu Beratan Temple; Visit Tanah Lot; Transfer to airport');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (9,5,'Day 5',NULL,NULL,'Departure from Bali; Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (10,'go-batanes-20262027','GO Batanes 2026–2027','Batanes, Philippines','Batanes, Philippines GO Batanes 2026–2027','Airline: Philippine Airlines',4,3,1,'domestic','Philippine Airlines',NULL,'Roundtrip airfare via Philippine Airlines
7kg hand carry
10kg check-in baggage
3 nights hotel accommodation
Roundtrip airport transfers via private company
Roundtrip boat transfers
Meals as per itinerary (3B-3L)
Daily hotel breakfast
Fully loaded tours
Licensed tour guide
Bottled water
LGU fees
Environmental fee
Travel insurance','₱400 fuel surcharge (Note: amount is subject to change)
Ecotourism fee
Visitor ID fee (effective June 15, 2026)');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (74,10,'2026-07-10','2026-07-13','Clark',4,3,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (75,10,'2026-08-21','2026-08-24','Clark',4,3,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (76,10,'2026-09-04','2026-09-07','Clark',4,3,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (77,10,'2026-10-30','2026-11-02','Clark',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (77,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (78,10,'2026-11-20','2026-11-23','Clark',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (78,1,'Departure surcharge',1000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (79,10,'2026-12-23','2026-12-26','Clark',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (79,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (80,10,'2026-12-30','2027-01-02','Clark',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (80,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (81,10,'2027-01-13','2027-01-16','Clark',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (81,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (82,10,'2027-01-22','2027-01-25','Clark',4,3,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (83,10,'2027-02-13','2027-02-16','Clark',4,3,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (84,10,'2027-03-19','2027-03-22','Clark',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (84,1,'Departure surcharge',6000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (85,10,'2027-04-01','2027-04-04','Clark',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (85,1,'Departure surcharge',6000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (86,10,'2027-05-01','2027-05-04','Clark',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (86,1,'Departure surcharge',6000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (87,10,'2027-06-11','2027-06-14','Clark',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (87,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (10,'Starting price',NULL,28888.0,'PHP','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (10,1,'Day 1','Lunch',NULL,'Departure from Clark; Arrival in Basco; Transfer to hotel; Free time; Enjoy Batan North Tour — visit the following; Valugan Boulder Bay; Japanese Tunnel; Basco Cathedral; Tukon Chapel; Basco Lighthouse; Basco Rolling Hills; Radar Station; Casa Real; Amandangat; Kilometer Zero');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (10,2,'Day 2','Breakfast + Lunch',NULL,'Proceed to Sabtang Island via Faluwa; Transfer to Ivana Port; Transfer to hotel; Free time; Enjoy Sabtang Island Tour — visit the following; San Vicente Ferrer Church; Savidug Community; Savidug Idjang Fortress; Tinyan Viewing of Pacific Ocean; Vernacular Houses; Chavayan Community Vernacular Houses; Ahaw Arc; Morong Beach; Souvenir Shops');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (10,3,'Day 3','Breakfast + Lunch',NULL,'Enjoy Batan South Tour — visit the following; Racuh A Payaman; Mahatao Church Complex; Chawa View Deck; Mahatao Shelter Port; Maydangeb White Beach (No swimming); San Jose Spanish Bridge; House of Dakay; Honesty Coffee Shop; Ivana Church Complex; Mutchong Viewpoint; Itbud Church; Madangay Hills & Alapad Rock Formation; BAMSO Museum; Transfer to hotel');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (10,4,'Day 4','Breakfast',NULL,'Transfer to airport for departure; Departure for Clark');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (11,'go-boracay-20262027','GO Boracay 2026–2027','Boracay, Philippines','Boracay, Philippines GO Boracay 2026–2027',NULL,NULL,NULL,1,'domestic',NULL,NULL,'Roundtrip airfare via Cebu Pacific (via Caticlan)
7KG hand carry
3 nights hotel accommodation
Daily hotel breakfast
Roundtrip airport transfers via private company
Terminal fee
Environmental fee','Check-in baggage
Travel insurance
₱400 fuel surcharge (Note: Amount is subject to change.)');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (88,11,'2026-07-02','2026-07-05','Manila',NULL,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (89,11,'2026-08-20','2026-08-23','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (89,1,'Departure surcharge',1000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (90,11,'2026-09-24','2026-09-27','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (90,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (91,11,'2026-10-28','2026-10-31','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (91,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (92,11,'2026-11-27','2026-11-30','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (92,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (93,11,'2026-12-05','2026-12-08','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (93,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (94,11,'2026-12-23','2026-12-26','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (94,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (95,11,'2026-12-26','2026-12-29','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (95,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (96,11,'2027-01-13','2027-01-16','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (96,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (97,11,'2027-01-28','2027-01-31','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (97,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (98,11,'2027-02-13','2027-02-16','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (98,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (99,11,'2027-02-25','2027-02-28','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (99,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (100,11,'2027-03-24','2027-03-27','Manila',NULL,NULL,'Bus 1','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (100,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (101,11,'2027-03-31','2027-04-03','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (101,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (102,11,'2027-04-01','2027-04-04','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (102,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (103,11,'2027-04-07','2027-04-10','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (103,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (104,11,'2027-04-08','2027-04-11','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (104,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (105,11,'2027-04-09','2027-04-12','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (105,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (106,11,'2027-04-21','2027-04-24','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (106,1,'Departure surcharge',6000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (107,11,'2027-04-22','2027-04-25','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (107,1,'Departure surcharge',6000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (108,11,'2027-04-28','2027-05-01','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (108,1,'Departure surcharge',6000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (109,11,'2027-04-29','2027-05-02','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (109,1,'Departure surcharge',6000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (110,11,'2027-05-01','2027-05-04','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (110,1,'Departure surcharge',6000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (111,11,'2027-05-05','2027-05-08','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (111,1,'Departure surcharge',6000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (112,11,'2027-05-12','2027-05-15','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (112,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (113,11,'2027-05-13','2027-05-16','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (113,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (114,11,'2027-05-14','2027-05-17','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (114,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (115,11,'2027-05-19','2027-05-22','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (115,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (116,11,'2027-05-27','2027-05-30','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (116,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (117,11,'2027-06-02','2027-06-05','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (117,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (118,11,'2027-06-04','2027-06-07','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (118,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (119,11,'2027-06-09','2027-06-12','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (119,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (120,11,'2027-06-10','2027-06-13','Manila',NULL,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (120,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (11,'Mandarin Nest Boracay','Twin sharing',16888.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (11,'Mandarin Nest Boracay','Triple sharing',16588.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (11,'Henann Regency Resort & Spa','Twin sharing',17888.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (11,'Henann Regency Resort & Spa','Triple sharing',17888.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (11,'Paradise Garden Boracay','Twin sharing',13888.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (11,'Paradise Garden Boracay','Triple sharing',13888.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (11,'La Carmela de Boracay','Twin sharing',12888.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (11,'La Carmela de Boracay','Triple sharing',12888.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (11,'Bamboo Beach Resort Boracay','Twin sharing',11888.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (11,'Bamboo Beach Resort Boracay','Triple sharing',11888.0,'PHP','per person');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (12,'habibi-dubai-abu-dhabi-20262027','Habibi Dubai & Abu Dhabi 2026–2027','Dubai & Abu Dhabi','Dubai & Abu Dhabi Habibi Dubai & Abu Dhabi 2026–2027',NULL,7,5,1,'international',NULL,NULL,'Roundtrip International Airfare
Check-in Baggage w/ 7 KG Hand Carry
Private Coach
5 Nights Hotel Accommodation in 4-Star (Based on DBL/TWN Sharing)
Meals as specified
Meals on Board (via EK)
Tours as specified
English-Speaking Tour Guide
Filipino Tour Escort','Tipping
Visa Fee
Travel Insurance
PH Travel Tax (via 5J)
Airline Tax (via EK)
Tourism Tax');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (121,12,'2026-10-28','2026-11-03','Manila',7,5,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (122,12,'2026-11-25','2026-12-01','Manila',7,5,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (123,12,'2026-12-23','2026-12-29','Manila',7,5,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (124,12,'2026-12-24','2026-12-30','Manila',7,5,'Emirates','available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (125,12,'2026-12-30','2027-01-05','Manila',7,5,'Emirates','available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (12,'Starting price',NULL,1388.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (12,1,'Day 1','Manila → Dubai','Meals on board + Dinner','Departure from Manila; Arrival in Dubai');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (12,2,'Day 2','Old Dubai & Modern Dubai','Breakfast + Lunch','Visit Old Dubai; Visit Dubai Museum, Old Town of Bastakiya, cross the creek by Arabic Dhow (Water Taxi), Traditional Spice & Gold Souk; Visit Leather Emporium & Dubai Mall; Photo stop at Dubai Aquarium; Photo stop at Burj Khalifa 124th Floor (Tickets are optional); Enjoy Musical Dancing Fountains');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (12,3,'Day 3','Miracle Garden & Desert Safari','Breakfast + Lunch + Dinner','Visit Miracle Garden; Visit Modern Dubai; Photo stop at Burj Al Arab, Atlantis Hotel, Madinat Jumeirah, Visit Palm Jumeirah; Visit Islamic Art Gallery; Enjoy Desert Safari by 4x4 Land Cruiser SUV w/ Sand Dunes Drive; Enjoy Belly Dance & Arabic Dance, Henna Tattooing, BBQ Dinner, & Camel Ride at the camp');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (12,4,'Day 4','Abu Dhabi','Breakfast + Lunch','Proceed to Abu Dhabi; Photo stop at Ferrari World & YAS Mall; Visit Heritage Village & Date Market; Visit Sheikh Zayed Grand Mosque; Transfer back to Dubai; Visit Global Village');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (12,5,'Day 5','Free Day','Breakfast','Enjoy Free Day!');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (12,6,'Day 6','Free and Easy → Departure','Breakfast + Meals on board','Free and Easy!; Transfer to airport; Departure for Manila');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (12,7,'Day 7','Arrival in Manila',NULL,'Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (13,'go-el-nido-20262027','GO El Nido 2026–2027','El Nido, Philippines','El Nido, Philippines GO El Nido 2026–2027',NULL,4,NULL,1,'domestic',NULL,NULL,'Roundtrip Airfare via Cebu Pacific
7KG Hand Carry
3 Nights Hotel Accommodation
Standard AC Room (Decent Budget Hotel)
Daily Breakfast
Tour A
Tour C
Roundtrip Airport Van Transfers
Lagoon User Fee
Environmental Fee','Check-in Baggage
Travel Insurance
₱400 Fuel Surcharge (Note: Amount is subject to change.)');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (126,13,'2026-07-02','2026-07-05','Manila',4,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (127,13,'2026-08-28','2026-08-31','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (127,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (128,13,'2026-09-17','2026-09-20','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (128,1,'Departure surcharge',1000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (129,13,'2026-10-28','2026-10-31','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (129,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (130,13,'2026-11-28','2026-12-01','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (130,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (131,13,'2026-12-24','2026-12-27','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (131,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (132,13,'2027-01-27','2027-01-30','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (132,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (133,13,'2027-02-11','2027-02-14','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (133,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (134,13,'2027-02-24','2027-02-27','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (134,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (135,13,'2027-03-24','2027-03-27','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (135,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (136,13,'2027-04-07','2027-04-10','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (136,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (137,13,'2027-04-14','2027-04-17','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (137,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (138,13,'2027-04-15','2027-04-18','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (138,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (139,13,'2027-04-21','2027-04-24','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (139,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (140,13,'2027-04-28','2027-05-01','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (140,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (141,13,'2027-04-29','2027-05-02','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (141,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (142,13,'2027-05-05','2027-05-08','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (142,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (143,13,'2027-05-06','2027-05-09','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (143,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (144,13,'2027-05-07','2027-05-10','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (144,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (145,13,'2027-05-12','2027-05-15','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (145,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (146,13,'2027-05-13','2027-05-16','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (146,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (147,13,'2027-06-04','2027-06-07','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (147,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (148,13,'2027-06-10','2027-06-13','Manila',4,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (148,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (13,'South Anchorage Inn','Twin/Triple sharing',17888.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (13,'South Anchorage Inn','Quad sharing',16888.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (13,'Rovic''s Tourist Hotel','Twin/Triple sharing',15888.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (13,'Rovic''s Tourist Hotel','Quad sharing',14888.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (13,'Ipil Suites','Twin/Triple sharing',17888.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (13,'Ipil Suites','Quad sharing',16888.0,'PHP','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (13,1,'Day 1',NULL,NULL,'Departure from Manila; Arrival at Puerto Princesa; Proceed to El Nido for check-in');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (13,2,'Day 2','Breakfast',NULL,'Tour A (Island Hopping); Visit Big or Small Lagoon; Visit Shimizu Island; Visit Seven Commando Beach; Visit Payong-Payong Beach; Visit Secret Lagoon');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (13,3,'Day 3','Breakfast',NULL,'Tour C (Island Hopping); Visit Helicopter Island; Visit Hidden Beach; Visit Talisay Beach; Visit Matinloc Straight (Snorkeling); Visit Secret Beach');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (13,4,'Day 4','Breakfast',NULL,'Free time!; Check out at the hotel; Proceed to Puerto Princesa for departure to Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (14,'memorable-japan-best-of-hokkaido-2027','Memorable Japan: Best of Hokkaido 2027','Japan','Japan Hakodate • Noboribetsu • Sapporo • Chitose Memorable Japan: Best of Hokkaido 2027','Hakodate • Noboribetsu • Sapporo • Chitose. Airline: Japan Airlines',8,NULL,1,'international','Japan Airlines',NULL,'Roundtrip airfare via Japan Airlines
Check-in baggage w/ hand carry
5 nights hotel accommodation (based on TWN/DBL sharing)
Private coach
Meals as specified
Fully loaded tours
English-speaking guide
Filipino tour escort','Airline taxes
Tipping
Travel insurance
Japan visa');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (149,14,'2027-01-31','2027-02-07','Manila',8,NULL,'Snow Festival actual dates','available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (14,'Group rate','40+ pax',2288.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (14,'Group rate','35+ pax',2388.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (14,'Group rate','30+ pax',2488.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (14,'Group rate','25+ pax',2588.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (14,'Group rate','20+ pax',2688.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (14,1,'Day 1',NULL,'None','Departure from Manila');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (14,2,'Day 2',NULL,'Lunch + Dinner','Arrival at Hakodate; Photostop at Goyorkaku Tower; Visit Redbricks Kanemori & Hachiman Slope Road; Visit Hakodate Orthodox Church (if permitted/open); Enjoy Mt. Hakodate w/ Ropeway');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (14,3,'Day 3',NULL,'Breakfast + Lunch + Dinner','Proceed to Noboribetsu; Visit Noboribetsu Date Jidaimura; Visit Jigokudani Hell Valley');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (14,4,'Day 4',NULL,'Breakfast + Lunch + Dinner','Proceed to Silo Observatory Deck; Visit Rusutsu Ski Resort (ski suit & equipment not included); Shop at Mitsui Outlet Park');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (14,5,'Day 5',NULL,'Breakfast + Lunch + Dinner','Visit Asahikawa Sake Brewery, Asahiyama Zoo w/ Penguin Parade; Enjoy Unli Seafood Dinner @ Nanda Crab Buffet (unlimited seafood dinner including king crab)');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (14,6,'Day 6',NULL,'Breakfast','Enjoy free time; Enjoy Sapporo Snow Festival');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (14,7,'Day 7',NULL,'Breakfast + Lunch','Visit Otaru Canal, Kitaichi Glass, Music Box Museum; Shop at Shiroi Koibito Park; Transfer to airport; Departure from Hakodate; Flight to Haneda');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (14,8,'Day 8',NULL,'Meals on board','Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (15,'go-iloilo-guimaras-20262027','GO Iloilo Guimaras 2026–2027','Iloilo & Guimaras, Philippines','Iloilo & Guimaras, Philippines GO Iloilo Guimaras 2026–2027',NULL,4,3,1,'domestic',NULL,NULL,'Roundtrip airfare w/ 7kg hand carry only
2 nights hotel in Guimaras Island (beach resort)
1 night hotel in Iloilo City
Tourist van
Roundtrip airport transfers
Licensed tour guide
Roundtrip pumpboat (Iloilo–Guimaras–Iloilo)
3 breakfasts, 2 lunches, 2 dinners
Sweet Guimaras mango
Fully loaded tours w/ entrances
Island hopping
All taxes and fees','Check-in baggage
Travel insurance
₱1,000 fuel surcharge (Note: amount is subject to change.)');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (150,15,'2026-07-22','2026-07-25','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (150,1,'Departure surcharge',1000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (151,15,'2026-08-20','2026-08-23','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (151,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (152,15,'2026-09-10','2026-09-13','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (152,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (153,15,'2026-10-29','2026-11-01','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (153,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (154,15,'2026-11-27','2026-11-30','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (154,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (155,15,'2027-03-24','2027-03-27','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (155,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (156,15,'2027-03-25','2027-03-28','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (156,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (157,15,'2027-03-31','2027-04-03','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (157,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (158,15,'2027-04-01','2027-04-04','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (158,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (159,15,'2027-04-07','2027-04-10','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (159,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (160,15,'2027-04-14','2027-04-17','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (160,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (161,15,'2027-04-15','2027-04-18','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (161,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (162,15,'2027-04-21','2027-04-24','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (162,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (163,15,'2027-04-28','2027-05-01','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (163,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (164,15,'2027-04-29','2027-05-02','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (164,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (165,15,'2027-05-05','2027-05-08','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (165,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (166,15,'2027-05-07','2027-05-10','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (166,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (167,15,'2027-05-12','2027-05-15','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (167,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (168,15,'2027-06-10','2027-06-13','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (168,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (15,'Starting price',NULL,15888.0,'PHP','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (15,1,'Day 1','Lunch + Dinner',NULL,'Departure from Manila; Breakfast at La Paz Batchoy (own account); Transfer (Proceed to Parola Wharf, boat transfer to Jordan Wharf, transfer to Jordan Wharf entry point); Visit San Lorenzo Wind Farm Project; Visit Guimaras Landmark; Lunch at the local seafood restaurant; Visit Trappist Monastery; Proceed to resort for check-in; Free time for rest and swimming; Dinner at the resort; Overnight at the resort; Free night');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (15,2,'Day 2','Breakfast + Lunch + Dinner',NULL,'Breakfast at the resort; Enjoy Island Hopping Tour. Visit the following; Natago Beach Resort; La Murawan; Baras Cave; Ave Maria Islet; Lunch at the resort; Free and easy (Swim! Dive! Swim!); Dinner at the resort; Overnight at the resort');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (15,3,'Day 3','Breakfast',NULL,'Breakfast at the resort; Free time; Checkout at the hotel; Lunch at the resort (own account); Transfer (Pick-up at the resort, proceed to Jordan Wharf exit, boat fares to Parola Wharf, Parola Wharf hotel transfer); Check-in at the hotel; Dinner (own account); Overnight at the hotel');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (15,4,'Day 4','Breakfast',NULL,'Breakfast at the hotel; Checkout and pick-up; Visit Garin Farm; Visit Miag-ao Church; Visit Molo Mansion; Visit Molo Church; Enjoy Festive Walk to Brandy Museum; Enjoy Calle Real Rolling Tour. Visit the following; Philippine Maritime Museum; Iloilo Economic History Museum; Iloilo Prison Jail Museum; Visit Biscocho Haus; Visit Jaro Cathedral Church; Proceed to Iloilo International Airport; Departure for Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (16,'heartfelt-korea-20262027-out-cebu','Heartfelt Korea 2026–2027 (Out Cebu)','South Korea','South Korea Heartfelt Korea 2026–2027 (Out Cebu)',NULL,6,4,1,'international',NULL,NULL,'Roundtrip airfare via Cebu Pacific
4 nights hotel accommodation (based on TWN/TRP)
7 KG hand carry
Transfers & tours via private coach
Meals as specified (4B-4L-4D)
Fully loaded tours
English-speaking tour guide
Filipino tour escort
Heartfelt Korea Experience','Tipping
PH travel tax
Travel insurance
Korean visa
Check-in baggage');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (169,16,'2026-10-27','2026-11-01','Cebu',6,4,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (170,16,'2026-11-22','2026-11-27','Cebu',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (171,16,'2026-11-28','2026-12-03','Cebu',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (172,16,'2026-12-19','2026-12-24','Cebu',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (173,16,'2026-12-22','2026-12-27','Cebu',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (174,16,'2026-12-24','2026-12-29','Cebu',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (175,16,'2026-12-25','2026-12-30','Cebu',6,4,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (176,16,'2026-12-28','2027-01-02','Cebu',6,4,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (177,16,'2027-03-24','2027-03-29','Cebu',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (178,16,'2027-04-01','2027-04-06','Cebu',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (179,16,'2027-04-07','2027-04-12','Cebu',6,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (180,16,'2027-04-08','2027-04-13','Cebu',6,4,NULL,'available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (16,'Starting price',NULL,39888.0,'PHP','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (16,1,'Day 1','Cebu → Incheon',NULL,'Departure from Cebu; Arrival in Incheon');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (16,2,'Day 2',NULL,'Breakfast + Lunch + Dinner','Visit Dumulmeori Park with Nami Island; Explore Ikseondong Hanok Village (NEW!); Explore Hongdae Picasso Street');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (16,3,'Day 3',NULL,'Breakfast + Lunch + Dinner','Visit COEX Mall with Starfield Library; For spring, summer & autumn: Visit Lotte World or Everland Theme Park with Safari World; For winter: Enjoy Half-day Ski Experience; Optional: Ski Equipment & Ski Suit; Visit Lotte World');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (16,4,'Day 4',NULL,'Breakfast + Lunch + Dinner','Visit N Seoul Tower with Love Padlock Wall (no lift); Visit National Ginseng Gallery; Visit Cosmetic Shop; Visit Korea Seaweed Museum with Hanbok Wearing Experience and Gimbap Making Experience; Enjoy Painter''s Hero Show');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (16,5,'Day 5',NULL,'Breakfast + Lunch + Dinner','Visit Gyeongbokgung Royal Palace; Visit Red Pine Gallery & Amethyst Factory; Free time shopping at Myeongdong Street, Duty Free Shop; Visit Local Cookie & Souvenir Shop; Transfer to airport');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (16,6,'Day 6','Incheon → Cebu',NULL,'Arrival in Cebu');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (17,'heartfelt-korea-winter-2026-out-of-clark','Heartfelt Korea — Winter 2026 (Out of Clark)','South Korea','South Korea Heartfelt Korea — Winter 2026 (Out of Clark)','Airline: Aero K',6,NULL,1,'international','Aero K',NULL,'Roundtrip airfare via Aero K Airlines
20 KG check-in baggage with 10 KG hand carry
4 nights hotel accommodation
Meals as specified
Private coach
Fully loaded tours
English-speaking tour guide
Filipino tour escort
Heartfelt Korea Experience','Airline taxes
Korean visa
Travel insurance
Tipping
PH travel tax (pay at the airport)');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (181,17,'2026-12-21','2026-12-26','Clark',6,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (182,17,'2026-12-22','2026-12-27','Clark',6,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (183,17,'2026-12-23','2026-12-28','Clark',6,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (184,17,'2026-12-24','2026-12-29','Clark',6,NULL,NULL,'available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (17,'Starting price',NULL,788.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (17,1,'Day 1',NULL,'Lunch','Departure from Clark; Arrival at Cheongju International Airport; Visit N Seoul Tower with Love Padlock Wall (No lift!); Visit Gyeongbokgung Royal Palace; Transfer to hotel');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (17,2,'Day 2',NULL,'Breakfast, Lunch, Dinner','Visit Korea Seaweed Museum with Hanbok Wearing Experience; Visit Dumulmeori Park; Visit Nami Island');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (17,3,'Day 3',NULL,'Breakfast, Lunch, Dinner','Enjoy and visit Ski Resort; Optional: Enjoy Ski Experience; Visit COEX Mall with Starfield Library; Visit Lotte World');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (17,4,'Day 4',NULL,'Breakfast, Lunch, Dinner','Visit National Ginseng Gallery; Visit Cosmetic Shop; Visit Ikseondong Hanok Village; Visit Hongdae Picasso Street; Enjoy Painter''s Hero Show');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (17,5,'Day 5',NULL,'Breakfast, Lunch','Visit Red Pine Gallery & Amethyst Factory; Free time at Myeongdong Street & Duty Free Shop; Transfer to airport; Departure from Cheongju');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (17,6,'Day 6',NULL,NULL,'Arrival in Clark');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (18,'wo-ai-ni-shanghai-2027','Wo Ai Ni Shanghai 2027','Shanghai, China','Shanghai, China Wo Ai Ni Shanghai 2027','Airline: Juneyao Air',6,NULL,1,'international','Juneyao Air',NULL,'Roundtrip airfare via Juneyao Airlines
23 KG check-in baggage with 7 KG hand carry
Private coach
Daily breakfast
Meals as specified
Fully loaded tours
4 nights hotel accommodation (based on twin sharing)
English-speaking guide
Filipino tour escort','PH travel tax
China visa
Tipping
Travel insurance');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (185,18,'2027-01-19','2027-01-24','Manila',6,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (186,18,'2027-02-26','2027-03-03','Manila',6,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (187,18,'2027-03-16','2027-03-21','Manila',6,NULL,NULL,'available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (18,'Group rate','20+ pax',888.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (18,'Group rate','15+ pax',988.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (18,'Group rate','10+ pax',1088.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (18,1,'Day 1',NULL,'Meals on board + Dinner','Departure from Manila; Arrival in Shanghai; Visit the North Bund; Visit The Giant Silver Egg, Yuyuan Garden, and Chenghuang Temple Business District');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (18,2,'Day 2',NULL,'Breakfast + Lunch + Dinner','Enjoy morning visit in Nanjing Road; Visit Jade Buddha Temple; Explore Xintiandi and Shikumen');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (18,3,'Day 3',NULL,'Breakfast + Lunch + Dinner','Enjoy morning visit in Tianzifang; Explore Anfu Road; Free time shopping at AP Plaza Tourist Shopping Mall');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (18,4,'Day 4',NULL,'Breakfast + Lunch + Dinner','Free time or join an Optional Tour; Shanghai Disneyland Tour; Zhujiajiao Water Town');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (18,5,'Day 5',NULL,'Breakfast + Lunch + Dinner','Visit Shanghai Starbucks Reserve Roastery; Visit Louis Vuitton Ship (Exterior); Visit Lujiazui "Big Three" Skyscrapers & Circular Pedestrian Footbridge; Enjoy shopping in Florentia Village; Transfer to airport for flight; Departure from Shanghai');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (18,6,'Day 6',NULL,'Meals on board','Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (19,'love-to-love-singapore-kuala-lumpur-20262027','Love to Love: Singapore & Kuala Lumpur 2026–2027','Singapore & Kuala Lumpur','Singapore & Kuala Lumpur Love to Love: Singapore & Kuala Lumpur 2026–2027','Airline: Cebu Pacific',6,NULL,1,'international','Cebu Pacific',NULL,'Roundtrip airfare via Cebu Pacific
7KG hand carry
2 nights in Singapore (based in 3-star)
2 nights in Kuala Lumpur (based in 3-star)
Private coach
Daily breakfast
Fully loaded tours
English-speaking guide
Filipino tour escort','Check-in baggage
PH travel tax
Tipping
Travel insurance');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (188,19,'2026-10-30','2026-11-04','Manila',6,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (189,19,'2026-12-22','2026-12-27','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (189,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (190,19,'2027-02-09','2027-02-14','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (190,1,'Departure surcharge',1000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (191,19,'2027-03-24','2027-03-29','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (191,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (192,19,'2027-04-09','2027-04-14','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (192,1,'Departure surcharge',6000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (193,19,'2027-05-05','2027-05-10','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (193,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (194,19,'2027-06-09','2027-06-14','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (194,1,'Departure surcharge',6000.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (19,'Starting price',NULL,39888.0,'PHP','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (19,1,'Day 1',NULL,NULL,'Arrival in Singapore; Enjoy Singapore City Tour; Photo stop: Merlion Park, Kampong Glam, Thian Hock Keng Temple, Garden by the Bay; Pass by: Marina Bay Sands, Singapore Flyer, Parliament House, Singapore Cricket Club');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (19,2,'Day 2','(Breakfast)',NULL,'Free and Easy! or join an Optional Tour');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (19,3,'Day 3','(Breakfast)',NULL,'Proceed to Kuala Lumpur; Arrival in Kuala Lumpur; Enjoy Kuala Lumpur Night Tour; Photo stop at: River of Life, Independence Square, I Love KL Sign, Kuala Lumpur City Gallery, Kwai Chai Hong');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (19,4,'Day 4','(Breakfast)',NULL,'Visit Batu Caves; Enjoy Genting Highlands Trip; Enjoy Cable Car Rides at Genting Skyway Station; Visit Genting Highlands (own expense); Free time');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (19,5,'Day 5','(Breakfast)',NULL,'Enjoy Free Day!; Transfer to airport for departure');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (19,6,'Day 6',NULL,NULL,'Departure from Kuala Lumpur; Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (20,'disney-adventure-fly-cruise-2027','Disney Adventure – Fly & Cruise 2027','Singapore','Singapore Disney Adventure – Fly & Cruise 2027',NULL,5,4,1,'international',NULL,NULL,'Roundtrip airfare via Cebu Pacific
20 KG check-in baggage with 7 KG hand carry
1 night pre-cruise accommodation
3 nights Disney Adventure cruise (based on twin sharing)
Full board meals onboard
Post-cruise city tour in Singapore
Private transfers (pre and post)
English-speaking guide
Filipino tour escort','Port charges
Gratuities
PH travel tax (by own)');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (195,20,'2027-02-14','2027-02-18','Manila',5,4,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (196,20,'2027-03-28','2027-04-01','Manila',5,4,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (196,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (197,20,'2027-04-04','2027-04-08','Manila',5,4,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (197,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (198,20,'2027-04-18','2027-04-22','Manila',5,4,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (198,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (199,20,'2027-05-02','2027-05-06','Manila',5,4,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (199,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (200,20,'2027-05-16','2027-05-20','Manila',5,4,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (200,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (20,'Starting price',NULL,1288.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (20,1,'Day 1','Manila to Singapore',NULL,'Meals: none listed; Departure in Manila; Arrival in Singapore; Transfer to hotel');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (20,2,'Day 2','Embarkation',NULL,'Meals: Breakfast + Dinner; Proceed to the Marina Bay Cruise Centre; Embark on the Disney Adventure');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (20,3,'Day 3','On board',NULL,'Meals: Breakfast + Lunch + Dinner; Be enchanted with Disney-exclusive experiences; Explore seven unique themed areas');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (20,4,'Day 4','On board',NULL,'Meals: Breakfast + Lunch + Dinner; Enjoy world-class entertainment onboard; Immerse in magical, story-driven experiences (text cut off in the flyer)');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (20,5,'Day 5','Disembarkation and return',NULL,'Meals: Breakfast; Disembark at the Marina Bay Cruise Centre; Enjoy Singapore City Tour (half day); Transfer to airport; Departure from Singapore');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (21,'great-singapore-20262027','Great Singapore 2026–2027','Singapore','Singapore Great Singapore 2026–2027',NULL,4,3,1,'international',NULL,NULL,'Roundtrip airfare via Cebu Pacific
7 kg hand carry
Roundtrip airport transfer via private coach
3 nights hotel accommodation (based on twin sharing)
City tour
Professional tour guide during city tour
Daily breakfast','Travel insurance
Check-in baggage
PH travel tax
Tipping');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (201,21,'2026-06-09','2026-06-12','Manila',4,3,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (202,21,'2026-07-02','2026-07-06','Manila',4,3,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (203,21,'2026-08-27','2026-08-31','Manila',4,3,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (204,21,'2026-09-23','2026-09-26','Manila',4,3,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (205,21,'2026-10-28','2026-11-01','Manila',4,3,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (206,21,'2026-11-26','2026-11-30','Manila',4,3,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (207,21,'2026-12-04','2026-12-08','Manila',4,3,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (208,21,'2026-12-23','2026-12-27','Manila',4,3,'partly obscured','full');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (208,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (209,21,'2026-12-24','2026-12-28','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (209,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (210,21,'2026-12-25','2026-12-29','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (210,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (211,21,'2026-12-26','2026-12-30','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (211,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (212,21,'2026-12-31','2027-01-04','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (212,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (213,21,'2027-01-13','2027-01-17','Manila',4,3,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (214,21,'2027-02-11','2027-02-15','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (214,1,'Departure surcharge',1000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (215,21,'2027-02-24','2027-02-28','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (215,1,'Departure surcharge',1000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (216,21,'2027-03-23','2027-03-27','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (216,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (217,21,'2027-03-26','2027-03-30','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (217,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (218,21,'2027-04-01','2027-04-05','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (218,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (219,21,'2027-04-08','2027-04-12','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (219,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (220,21,'2027-04-14','2027-04-18','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (220,1,'Departure surcharge',7000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (221,21,'2027-04-21','2027-04-25','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (221,1,'Departure surcharge',7000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (222,21,'2027-04-29','2027-05-03','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (222,1,'Departure surcharge',7000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (223,21,'2027-05-06','2027-05-10','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (223,1,'Departure surcharge',7000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (224,21,'2027-05-13','2027-05-17','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (224,1,'Departure surcharge',7000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (225,21,'2027-06-02','2027-06-06','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (225,1,'Departure surcharge',7000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (226,21,'2027-07-15','2027-07-19','Manila',4,3,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (226,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (21,'Starting price',NULL,32888.0,'PHP','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (21,1,'Day 1',NULL,NULL,'Departure from Manila; Arrival in Singapore Changi Airport; Transfer to hotel; Free & Easy!');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (21,2,'Day 2','Breakfast',NULL,'Breakfast at the hotel; Proceed to City Tour; Photo stops: Merlion, Kampong Glam, Tian Hock Keng Temple, Gardens by the Bay; Pass by: Marina Bay Sands, Singapore Flyer, Parliament House, Cricket, National Gallery; Free & Easy!');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (21,3,'Day 3','Breakfast',NULL,'Breakfast at the hotel; Free & Easy!; Suggested activities; Discover scenic views; Enjoy walking around nearby spots; Enjoy shopping at nearby markets');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (21,4,'Day 4','Breakfast',NULL,'Breakfast at the hotel; Transfer to airport for departure; 4 Days / 3 Nights option; Departure from Singapore; Flight: 5J806 SIN–MNL, 18:25–22:30; Arrival in Manila');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (21,5,'Day 5','(5 Days / 3 Nights option)',NULL,'Departure from Singapore; Flight: 5J804 SIN–MNL, 01:50–05:45; Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (22,'unforgettable-taiwan-the-golden-road-2027','Unforgettable Taiwan: The Golden Road 2027','Taiwan','Taiwan Taoyuan • Taipei • Taichung • Chiayi • Alishan • Kaohsiung Unforgettable Taiwan: The Golden Road 2027','Taoyuan • Taipei • Taichung • Chiayi • Alishan • Kaohsiung',5,NULL,1,'international',NULL,NULL,'Roundtrip Airfare via Cebu Pacific
7 KG Hand Carry
Private Coach
Meals as specified
3 Nights Hotel Accommodation
Fully Loaded Tours
English-Speaking Guide
Filipino Tour Escort','PH Travel Tax
Tipping
Check-in Baggage
Travel Insurance');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (227,22,'2027-01-05','2027-01-09','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (227,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (228,22,'2027-02-10','2027-02-14','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (228,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (229,22,'2027-02-24','2027-02-28','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (229,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (230,22,'2027-03-23','2027-03-27','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (230,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (231,22,'2027-04-07','2027-04-11','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (231,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (232,22,'2027-04-08','2027-04-12','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (232,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (233,22,'2027-04-15','2027-04-19','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (233,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (234,22,'2027-04-20','2027-04-24','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (234,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (235,22,'2027-04-28','2027-05-02','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (235,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (236,22,'2027-04-29','2027-05-03','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (236,1,'Departure surcharge',4000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (237,22,'2027-05-07','2027-05-11','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (237,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (238,22,'2027-05-08','2027-05-12','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (238,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (239,22,'2027-05-26','2027-05-30','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (239,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (240,22,'2027-06-02','2027-06-06','Manila',5,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (241,22,'2027-06-09','2027-06-13','Manila',5,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (242,22,'2027-06-10','2027-06-14','Manila',5,NULL,NULL,'available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (22,'Starting price',NULL,32888.0,'PHP','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (22,1,'Day 1','Manila → Taoyuan, Taipei → Taichung','Lunch','Departure from Manila; Arrival in Taoyuan; Visit Pineapple Cake Factory (DIY Experience); Photostop at Taipei 101 (No observatory); Visit Jade Handicraft Center; Visit Ximending Shopping Area');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (22,2,'Day 2','Taichung → Chiayi','Breakfast + Lunch','Enjoy DIY Square Cookies; Visit National Chung Cheng University (Location of Meteor Garden); Visit Hinoki Village');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (22,3,'Day 3','Chiayi → Kaohsiung','Breakfast + Lunch','Visit Alishan National Park; Visit Fenqihu Old Street');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (22,4,'Day 4','Kaohsiung → Taoyuan','Breakfast + Lunch','Visit Foguang Shan Buddha Museum; Experience DIY Grain grinding; Visit Pier Art 2 & Great Harbor Bridge; Enjoy Ruifeng Night Market; Transfer to airport');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (22,5,'Day 5','Taoyuan → Manila','None','Departure from Taoyuan; Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (23,'golden-thailand-20262027','Golden Thailand 2026–2027','Thailand','Thailand Pattaya • Bangkok Golden Thailand 2026–2027','Pattaya • Bangkok',5,NULL,1,'international',NULL,NULL,'Roundtrip airfare via Cebu Pacific
7 kg hand carry
1 night in Pattaya (based on 5-star)
2 nights in Bangkok (based on 4-star)
High-valued meals (3B-2L-2D)
Private coach
Fully loaded tours
English-speaking guide
Filipino tour escort','PH travel tax
Tipping
Travel insurance
Check-in baggage');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (243,23,'2026-07-22','2026-07-26','Manila',5,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (244,23,'2026-08-21','2026-08-25','Manila',5,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (245,23,'2026-08-27','2026-08-31','Manila',5,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (246,23,'2026-09-16','2026-09-20','Manila',5,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (247,23,'2026-10-31','2026-11-04','Manila',5,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (248,23,'2026-11-29','2026-12-03','Manila',5,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (249,23,'2026-12-05','2026-12-09','Manila',5,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (250,23,'2026-12-22','2026-12-26','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (250,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (251,23,'2026-12-26','2026-12-30','Manila',5,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (252,23,'2026-12-29','2027-01-02','Manila',5,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (253,23,'2027-01-12','2027-01-16','Manila',5,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (254,23,'2027-02-10','2027-02-14','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (254,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (255,23,'2027-02-11','2027-02-15','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (255,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (256,23,'2027-02-24','2027-02-28','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (256,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (257,23,'2027-03-23','2027-03-27','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (257,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (258,23,'2027-03-24','2027-03-28','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (258,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (259,23,'2027-04-01','2027-04-05','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (259,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (260,23,'2027-04-07','2027-04-11','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (260,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (261,23,'2027-04-09','2027-04-13','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (261,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (262,23,'2027-04-11','2027-04-15','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (262,1,'Departure surcharge',3000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (263,23,'2027-04-14','2027-04-18','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (263,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (264,23,'2027-04-21','2027-04-25','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (264,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (265,23,'2027-04-22','2027-04-26','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (265,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (266,23,'2027-04-28','2027-05-02','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (266,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (267,23,'2027-04-29','2027-05-03','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (267,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (268,23,'2027-05-05','2027-05-09','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (268,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (269,23,'2027-05-06','2027-05-10','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (269,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (270,23,'2027-05-11','2027-05-15','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (270,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (271,23,'2027-05-12','2027-05-16','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (271,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (272,23,'2027-06-02','2027-06-06','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (272,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (273,23,'2027-06-10','2027-06-14','Manila',5,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (273,1,'Departure surcharge',5000.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (23,'Starting price',NULL,32888.0,'PHP','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (23,1,'Day 1','Manila → Bangkok → Pattaya','Lunch + Dinner','Departure from Manila; Arrival in Bangkok; Transfer to Pattaya; Visit Nong Nooch Village with Tram Riding; Enjoy Thai Cultural Show & Elephant Show; Visit Chocolate Factory');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (23,2,'Day 2','Pattaya → Bangkok','Breakfast + Lunch + Dinner','Visit Gems Gallery w/ Lights and Sound Show; Visit Sanctuary of Truth; Transfer to Bangkok; Visit Wat Arun Temple; Visit ICONSIAM; Enjoy Dinner Cruise');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (23,3,'Day 3','Bangkok','Breakfast','Enjoy Free Day!; Explore Pratunam area and other nearby stores around your hotel');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (23,4,'Day 4','Bangkok → Manila','Breakfast','Enjoy free time in the morning; Visit Siam Premium Outlet; Visit Wat Saket Temple; Shop at Asiatique The Riverfront night market; Transfer to airport');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (23,5,'Day 5','Arrival in Manila',NULL,'Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (24,'memorable-japan-tokyo-or-osaka-20262027','Memorable Japan: Tokyo or Osaka (2026–2027)','Japan','Japan Memorable Japan: Tokyo or Osaka (2026–2027)',NULL,5,NULL,1,'international',NULL,NULL,'Roundtrip airfare via Cebu Pacific
7 KG hand carry
4 nights hotel accommodation
Fully loaded tours
Private coach
Meals as specified (4B-2L-2D)
English-speaking tour guide
Filipino tour escort','Check-in baggage
PH travel tax
Tipping
Travel insurance
Japan visa');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (274,24,'2026-08-27','2026-08-31','Manila',5,NULL,'Tokyo route','full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (275,24,'2026-10-27','2026-10-31','Manila',5,NULL,'Tokyo route','full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (276,24,'2026-11-27','2026-12-01','Manila',5,NULL,'Tokyo route','full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (277,24,'2026-12-21','2026-12-25','Manila',5,NULL,'Tokyo route','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (277,1,'Departure surcharge',300.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (278,24,'2026-12-24','2026-12-28','Manila',5,NULL,'Tokyo route','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (278,1,'Departure surcharge',500.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (279,24,'2026-12-25','2026-12-29','Manila',5,NULL,'Tokyo route','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (279,1,'Departure surcharge',500.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (280,24,'2027-02-11','2027-02-15','Manila',5,NULL,'Tokyo route','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (280,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (281,24,'2027-03-23','2027-03-27','Manila',5,NULL,'Tokyo route','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (281,1,'Departure surcharge',200.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (282,24,'2027-03-27','2027-03-31','Manila',5,NULL,'Tokyo route','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (282,1,'Departure surcharge',200.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (283,24,'2027-03-30','2027-04-03','Manila',5,NULL,'Tokyo route','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (283,1,'Departure surcharge',200.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (284,24,'2027-03-31','2027-04-04','Manila',5,NULL,'Tokyo route','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (284,1,'Departure surcharge',200.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (285,24,'2027-04-08','2027-04-12','Manila',5,NULL,'Tokyo route','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (285,1,'Departure surcharge',200.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (286,24,'2027-04-22','2027-04-26','Manila',5,NULL,'Tokyo route','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (286,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (287,24,'2027-05-27','2027-05-31','Manila',5,NULL,'Tokyo route','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (287,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (288,24,'2027-06-10','2027-06-14','Manila',5,NULL,'Tokyo route','available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (289,24,'2026-07-29','2026-08-02','Manila',5,NULL,'Osaka route','full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (290,24,'2026-09-16','2026-09-20','Manila',5,NULL,'Osaka route','full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (291,24,'2026-11-02','2026-11-06','Manila',5,NULL,'Osaka route','full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (292,24,'2026-11-26','2026-11-30','Manila',5,NULL,'Osaka route','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (292,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (293,24,'2026-12-08','2026-12-12','Manila',5,NULL,'Osaka route','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (293,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (294,24,'2026-12-17','2026-12-21','Manila',5,NULL,'Osaka route','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (294,1,'Departure surcharge',300.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (295,24,'2027-04-06','2027-04-10','Manila',5,NULL,'Osaka route','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (295,1,'Departure surcharge',200.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (296,24,'2027-05-16','2027-05-20','Manila',5,NULL,'Osaka route','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (296,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (297,24,'2027-06-08','2027-06-12','Manila',5,NULL,'Osaka route','available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (24,'Starting price',NULL,1088.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (24,1,'Day 1','Manila → Tokyo','None listed','Departure from Manila; Arrival in Tokyo; Transfer to hotel');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (24,2,'Day 2','Tokyo','Breakfast + Lunch + Dinner','Visit Asakusa Sensō-ji; Visit Nakamise Street; Photostop at Sky Tree & Imperial Palace; Enjoy shopping at Duty Free Shop; Visit Shibuya Crossing; Visit Hachiko Statue');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (24,3,'Day 3','Tokyo','Breakfast + Lunch + Dinner','Proceed to Mt. Fuji Viewing Area; Visit Oshino Hakkai Villages; Visit Earthquake Museum Shop; Visit Gotemba Factory Outlet');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (24,4,'Day 4','Tokyo','Breakfast','Enjoy free time or avail an Optional Tour: Disneyland or DisneySea');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (24,5,'Day 5','Tokyo → Manila','Breakfast','Transfer to airport; Arrival in Manila');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (24,6,'Day 1','Manila → Osaka or Nagoya','None listed','Departure from Manila; Arrival in Osaka or Nagoya; Transfer to hotel');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (24,7,'Day 2','Osaka → Kyoto','Breakfast + Lunch + Dinner','Proceed to Kyoto; Visit Fushimi Inari Shrine, Kiyomizu Shopping Street, Arashiyama Bamboo Grove');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (24,8,'Day 3','Osaka → Nara','Breakfast + Lunch + Dinner','Photo stop at Osaka Castle; Visit Nara Deer Park, Tōdai-ji Temple, Dotonbori & Shinsaibashi');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (24,9,'Day 4','Osaka','Breakfast','Enjoy free time or avail an Optional Tour: Universal Studios Japan');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (24,10,'Day 5','Osaka → Manila','Breakfast','Transfer to airport; Departure from Osaka; Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (25,'memorable-japan-tokyo-to-osaka-20262027','Memorable Japan: Tokyo to Osaka (2026–2027)','Japan','Japan Tokyo • Fuji • Gifu • Kyoto • Osaka Memorable Japan: Tokyo to Osaka (2026–2027)','Tokyo • Fuji • Gifu • Kyoto • Osaka',6,NULL,1,'international',NULL,NULL,'Roundtrip airfare via Cebu Pacific
7KG hand carry
5 nights hotel accommodation
Private coach
Full board meals
Fully loaded tours
Universal Studios Japan entrance
Tokyo Disneyland or DisneySea entrance
English-speaking tour guide
Filipino tour escort','PH travel tax
Tipping
Travel insurance
Check-in baggage
Japan visa');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (298,25,'2026-12-23','2026-12-28','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (298,1,'Departure surcharge',500.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (299,25,'2026-12-24','2026-12-29','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (299,1,'Departure surcharge',500.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (300,25,'2027-02-09','2027-02-14','Manila',6,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (301,25,'2027-02-24','2027-03-01','Manila',6,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (302,25,'2027-03-31','2027-04-05','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (302,1,'Departure surcharge',200.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (303,25,'2027-04-01','2027-04-06','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (303,1,'Departure surcharge',200.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (304,25,'2027-04-09','2027-04-14','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (304,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (305,25,'2027-04-15','2027-04-20','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (305,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (306,25,'2027-05-06','2027-05-11','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (306,1,'Departure surcharge',100.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (307,25,'2027-06-10','2027-06-15','Manila',6,NULL,NULL,'available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (25,'Starting price',NULL,1888.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (25,1,'Day 1','Meals: Dinner',NULL,'Departure from Manila; Arrival in Tokyo; Visit Shibuya Crossing & Hachiko Statue; Visit Odaiba Tokyo Bay & Statue of Liberty (if time permits)');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (25,2,'Day 2','Meals: Breakfast',NULL,'Enjoy Tokyo Disneyland or DisneySea');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (25,3,'Day 3','Meals: Breakfast, Lunch, Dinner',NULL,'Visit Asakusa & Nakamise Shopping Street; Photo stop at Tokyo Skytree; Proceed to Mt. Fuji Area');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (25,4,'Day 4','Meals: Breakfast, Lunch, Dinner',NULL,'Visit Gotemba Factory Outlet; Photo stop at Oshino Hakkai; Proceed to Gifu');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (25,5,'Day 5','Meals: Breakfast, Lunch, Dinner',NULL,'Transfer to Kyoto; Visit Arashiyama Bamboo Forest & Fushimi Inari Shrine; Proceed to Osaka; Visit Shinsaibashi & Dotonbori');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (25,6,'Day 6','Meals: Breakfast',NULL,'Visit Osaka Castle; Enjoy Universal Studios Japan; Transfer to airport');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (26,'vietnam-rose-reloaded-20262027','Vietnam Rose Reloaded 2026–2027','Vietnam','Vietnam Vietnam Rose Reloaded 2026–2027',NULL,6,NULL,1,'international',NULL,NULL,'Roundtrip International Airfare
7 KG Hand Carry
23 KG Check-in Baggage (for Vietnam Airlines)
1 Night in Sapa (based on 5-Star)
1 Night in Hanoi (based on 4-Star)
1 Night in Ha Long City (based on 5-Star)
Overnight at Ambassador Cruise (5-Star Luxury Cruise)
Cave Dinner in Ha Long City
Meals as per itinerary (5B-5L-4D)
Private Coach
Fully Loaded Tours
English-Speaking Guide
Filipino Tour Escort','PH Travel Tax (for Cebu Pacific)
Airline Tax (for Vietnam Airlines)
Tipping
Travel Insurance
Check-in Baggage (for Cebu Pacific)');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (308,26,'2026-09-10','2026-09-15','Manila',6,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (309,26,'2026-11-26','2026-12-01','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (309,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (310,26,'2027-01-14','2027-01-19','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (310,1,'Departure surcharge',2000.0,'PHP','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (26,'Starting price',NULL,58888.0,'PHP','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (26,1,'Day 1','Manila → Hanoi → Sapa','Breakfast, Lunch, Dinner','Departure from Manila; Arrival in Hanoi; Proceed to Sapa; Visit Moana Cafe; Sightsee the following: Hoang Lien Son Mountain & Fansipan Peak Clouds; Visit Cat Cat Village; Check-in at hotel');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (26,2,'Day 2','Fansipan Mountain → Hanoi','Breakfast, Lunch','Visit Fansipan Mountain, "Roof of Indochina" (via Train and Cable Car); Transfer back to Sapa Town; Proceed to Hanoi');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (26,3,'Day 3','Hanoi → Ha Long City','Breakfast, Lunch, Dinner','Visit Tran Quoc Pagoda & St. Joseph Cathedral; Proceed to Ha Long City; Enjoy dinner at Dragon Pearl Cave, "A Theatre Inside a Mountain"; Overnight in Ha Long City');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (26,4,'Day 4','Ha Long Bay (Ambassador Signature Cruise)','Breakfast, Lunch, Dinner','Proceed to Ha Long Bay, "Vietnam''s Most Fascinating Wonder"; Embark the Ambassador Signature Cruise; Excursion to Viet Hai Fishing Village; Enjoy Happy Hour & Cooking Demonstration with Canapes; Enjoy a Premium Michelin-standard Dinner; Party on board!');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (26,5,'Day 5','Ha Long Bay → Hanoi','Breakfast, Lunch, Dinner','Enjoy Taichi on Sundeck or Piano Lounge; Explore Dark & Bright Cave (via Bamboo Boat or Kayak); Disembark the Ambassador Signature Cruise; Transfer back to Hanoi; Visit Mega Grand World; Enjoy free time shopping at: Dong Xuan Market, Hoan Kiem Lake, & Lotte Mall; Transfer to airport');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (26,6,'Day 6','Hanoi → Manila',NULL,'Departure from Hanoi; Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (27,'senses-of-morocco-2027','Senses of Morocco 2027','Morocco','Morocco Senses of Morocco 2027',NULL,11,8,1,'international',NULL,NULL,'Roundtrip Airfare
Check-in Baggage w/ Hand Carry
Overnight in Luxury Camp
8 Nights Hotel Accommodation
Full Board Meals
Fully Loaded Tours
Private Coach
Sightseeing & Entrances as specified
English-Speaking Tour Guide
Filipino Tour Escort
Visa Free','Airline Taxes
Travel Insurance
Tipping');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (311,27,'2027-03-08','2027-03-18','Manila',11,8,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (312,27,'2027-04-07','2027-04-17','Manila',11,8,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (313,27,'2027-05-01','2027-05-11','Manila',11,8,NULL,'available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (27,'Group rate','40+ pax',3288.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (27,'Group rate','35+ pax',3388.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (27,'Group rate','30+ pax',3488.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (27,'Group rate','25+ pax',3588.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (27,'Group rate','20+ pax',3688.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (27,1,'Day 1','Manila','Meals on board','Departure from Manila');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (27,2,'Day 2','Casablanca · Rabat','Meals on board + Dinner','Arrival in Casablanca; Enjoy Panoramic Tour of Casablanca including Residential District of Anfa, Corniche Waterfront; Photo stop at Hassan II Mosque');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (27,3,'Day 3','Casablanca · Rabat · Chefchaouen','Breakfast + Lunch + Dinner','Proceed to Rabat; Visit Royal Palace Mechouar, Hassan Tower, Mausoleum of Mohammed V, Oudaya Kasbah; Visit Blue City of Morocco');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (27,4,'Day 4','Chefchaouen · Meknes · Fez','Breakfast + Lunch + Dinner','Transfer to Meknes; Visit Bab Mansour & Agdal Reservoir; Continue to Fez');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (27,5,'Day 5','Fez','Breakfast + Lunch + Dinner','Enjoy Fez Tour; Visit the Royal Palace, Medieval Medina, Bou Inania Madrasa, Nejjarine Fountain, Karaouiyine Mosque & University, Mausoleum of Moulay Idris, traditional squares, and famous leather tanneries');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (27,6,'Day 6','Fez · Ifrane · Midelt · Merzouga','Breakfast + Lunch + Dinner','Depart for Ifrane; Stop by Midelt; Continue to Erfoud; Enjoy 4x4 Drive across desert tracks; Experience Camel Ride across golden dunes');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (27,7,'Day 7','Merzouga · Tinghir · Todra Gorges','Breakfast + Lunch + Dinner','Head to Tinghir; Continue travel to Todra Gorges and Kelaa M''Gouna; Pass by the Route of the Kasbahs; Overnight at Ouarzazate');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (27,8,'Day 8','Ouarzazate · Ait Ben Haddou · Marrakech','Breakfast + Lunch + Dinner','Visit Kasbah of Taourirt; Visit Ait Ben Haddou (UNESCO Heritage Site); En route to Marrakech');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (27,9,'Day 9','Marrakech','Breakfast + Lunch + Dinner','Visit Majorelle Gardens & Menara Gardens; Visit Koutoubia Mosque; Visit Bahia Palace; Visit to Jemaa el-Fnaa Square (UNESCO Heritage Site)');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (27,10,'Day 10&11','Marrakech · Casablanca · Manila','Breakfast + Meals on board','Transfer to airport; Departure from Casablanca; Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (28,'waka-waka-2026-2027-south-africa-tour-package','WAKA WAKA 2026-2027: South Africa Tour Package','South Africa','South Africa Johannesburg • Cape Town WAKA WAKA 2026-2027: South Africa Tour Package','Johannesburg • Cape Town',9,NULL,1,'international',NULL,15,'Roundtrip International Airfare
Domestic Flight to Cape Town
Check-in Baggage w/ Hand Carry
6 Nights Hotel Accommodation
Private Coach
Full Board High-End Meals
Fully Loaded Tours
English-Speaking Guide
Filipino Tour Escort
Sightseeing & Entrances as per itinerary','Travel Insurance
Visa Fee
Tipping
Airline Taxes');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (314,28,'2026-10-28','2026-11-05','Manila',9,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (315,28,'2027-03-24','2027-04-01','Manila',9,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (316,28,'2027-04-25','2027-05-03','Manila',9,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (317,28,'2027-05-26','2027-06-03','Manila',9,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (318,28,'2027-06-02','2027-06-10','Manila',9,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (319,28,'2027-06-06','2027-06-14','Manila',9,NULL,NULL,'available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (28,'Group rate','35+ pax',3488.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (28,'Group rate','30+ pax',3588.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (28,'Group rate','25+ pax',3688.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (28,'Group rate','20+ pax',3788.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (28,'Group rate','15+ pax',3988.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (28,1,'Day 1',NULL,NULL,'Meals: Meals on board; Highlights: Departure from Manila');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (28,2,'Day 2',NULL,NULL,'Meals: Meals on board + Lunch + Dinner; Highlights; Arrival in Johannesburg; Enjoy "Beast of a Feast" lunch at The Carnivore Restaurant; Proceed to the Blackbrick Sandton; Enjoy leisure time at the lodge; Transfer to Nelson Mandela Square; Enjoy leisure and shopping');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (28,3,'Day 3',NULL,NULL,'Meals: Breakfast + Lunch + Dinner; Highlights; Transfer to Ukutula Conservancy; Enjoy Guided Enrichment Walk with Lions in the African Bush; Transfer to Lesedi Cultural Village; Enjoy Cultural Tour and Dance Show');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (28,4,'Day 4',NULL,NULL,'Meals: Breakfast + Lunch + Dinner; Highlights; Transfer to Pretoria; Photo stop at The Union Buildings; Proceed to game lodge; Enjoy Guided 4x4 Safari Game Drive; Enjoy leisure time at the lodge');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (28,5,'Day 5',NULL,NULL,'Meals: Breakfast + Lunch + Dinner; Highlights; Enjoy Morning Guided 4x4 Safari Game Drive in Pilanesberg National Park; Transfer to airport for flight; Arrival in Cape Town');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (28,6,'Day 6',NULL,NULL,'Meals: Breakfast + Lunch; Highlights; Enjoy Aerial Cableway to Table Mountain; Transfer to Groot Constantia Wine Estate; Enjoy Non-Private Guided Cellar Tour (w/ wine tasting); Transfer to V&A Waterfront; Enjoy 12-Minute Hopper Helicopter Ride over Cape Town');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (28,7,'Day 7',NULL,NULL,'Meals: Breakfast + Lunch + Dinner; Highlights; Visit Boulder''s Beach, Middle Beach, and Foxy Beach Penguin Colony; Transfer to Cape Point Nature Reserve; Enjoy "The Flying Dutchman" Funicular to the Lighthouse; Photo stop at the "Cape of Good Hope"; Shop at V&A Waterfront');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (28,8,'Day 8',NULL,NULL,'Meals: Breakfast + Lunch + Meals on board; Highlights; Visit Hout Bay Harbour (Photo stop at Maiden''s Cove); Enjoy Seal Island Boat Cruise; Transfer to airport; Departure from Cape Town');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (28,9,'Day 9',NULL,NULL,'Meals: Meals on board; Highlights: Arrival in Manila');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (29,'treasures-of-turkiye-tales-of-europe-2026-2027-tour-package','Treasures of Türkiye (Tales of Europe) 2026-2027 Tour Package','Turkey','Turkey Istanbul • Canakkale • Kusadasi • Pamukkale • Konya • Cappadocia • Ankara Treasures of Türkiye (Tales of Europe) 2026-2027 Tour Package','Istanbul • Canakkale • Kusadasi • Pamukkale • Konya • Cappadocia • Ankara',11,NULL,1,'international',NULL,20,'Roundtrip International Airfare
Hand Carry w/ Check-in Baggage
5-Star Hotel Accommodation
Overnight in Cave Hotel
Full Board Meals
Private Coach
Fully Loaded Tours
Bottled Water
Taxes & Service Charges
Entrance Fees
English-Speaking Guide
Filipino Tour Escort','Travel Insurance
Visa Assistance & Fee
Tipping
Airline Taxes');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (320,29,'2026-10-31','2026-11-10','Manila',11,NULL,'Out Manila','available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (321,29,'2026-11-16','2026-11-26','Manila',11,NULL,NULL,'full');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (322,29,'2026-11-16','2026-11-26','Cebu',11,NULL,'Out Cebu','available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (323,29,'2026-12-20','2026-12-30','Manila',11,NULL,'Out Manila','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (323,1,'Departure surcharge',500.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (324,29,'2027-03-27','2027-04-06','Manila',11,NULL,'Out Manila','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (324,1,'Departure surcharge',200.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (325,29,'2027-04-12','2027-04-22','Manila',11,NULL,'Out Manila','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (325,1,'Departure surcharge',200.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (326,29,'2027-04-12','2027-04-22','Davao',11,NULL,'Out Davao','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (326,1,'Departure surcharge',200.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (327,29,'2027-04-12','2027-04-22','Cebu',11,NULL,'Out Cebu','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (327,1,'Departure surcharge',200.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (328,29,'2027-05-19','2027-05-28','Manila',11,NULL,'Out Manila','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (328,1,'Departure surcharge',200.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (329,29,'2027-06-02','2027-06-11','Manila',11,NULL,'Out Manila','available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (329,1,'Departure surcharge',200.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (29,'Group rate','35+ pax',1888.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (29,'Group rate','30+ pax',1988.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (29,'Group rate','25+ pax',2088.0,'USD','per person');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (29,'Group rate','20+ pax',2188.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (29,1,'Day 1','Manila / Davao / Cebu ➔ Istanbul',NULL,'Meals: Meals on board; Highlights: Departure from Manila, Davao, or Cebu');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (29,2,'Day 2','Istanbul',NULL,'Meals: Meals on board + Lunch + Dinner; Highlights; Arrival in Istanbul; Proceed to Old Town; Visit Blue Mosque, Hippodrome, St. Sophia Museum');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (29,3,'Day 3','Istanbul ➔ Canakkale',NULL,'Meals: Breakfast + Lunch + Dinner; Highlights; Transfer to Canakkale; Pass by Bridge of New 1915 Canakkale; Photo stop at Wooden Horse of Troy');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (29,4,'Day 4','Canakkale ➔ Kusadasi',NULL,'Meals: Breakfast + Lunch + Dinner; Highlights; Proceed to Kusadasi; Visit House of Virgin Mary');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (29,5,'Day 5','Kusadasi ➔ Pamukkale',NULL,'Meals: Breakfast + Lunch + Dinner; Highlights; Enjoy Fashion Show at the Leather Fashion House; Visit Ephesus Ancient City; Transfer to Pamukkale; Visit Hierapolis Ancient City & Cotton Castle');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (29,6,'Day 6','Pamukkale ➔ Konya ➔ Cappadocia',NULL,'Meals: Breakfast + Lunch + Dinner; Highlights; Visit Textile Store; Pass by Konya City; Visit Caravanserai; Proceed to Cappadocia');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (29,7,'Day 7','Cappadocia',NULL,'Meals: Breakfast + Lunch + Dinner; Highlights; Optional: Hot Air Balloon; Enjoy Cappadocia Sightseeing Tour; Visit Goreme Open Air Museum; Ozkonak Underground City (Photo stop at Goreme Valley, Mushroom Valley, Hisarroni Panorama, Uchisar Castle, Hunter Valley, Pigeon Valley, Pasabag Valley Fairy Chimneys); Visit Avanos Village, Pottery Shop, Jewelry Store, Carpet Factory');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (29,8,'Day 8','Cappadocia ➔ Ankara',NULL,'Meals: Breakfast + Lunch + Dinner; Highlights; Optional: Hot Air Balloon; Proceed to Ankara; Visit Salt Lake; Visit Ataturk Mausoleum');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (29,9,'Day 9','Ankara ➔ Istanbul',NULL,'Meals: Breakfast + Lunch + Dinner; Highlights; Transfer to Istanbul; Photo stop at Topkapi Palace; Proceed to Taksim; Stroll at Istiklal Street & Taksim Square');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (29,10,'Day 10&11','Istanbul ➔ Manila / Davao / Cebu',NULL,'Meals: Breakfast + Lunch + Meals on board; Highlights; Enjoy Bosphorus Cruise; Visit Grand Bazaar & Balat District; Transfer to airport for departure; Arrival in Manila, Davao, or Cebu');
INSERT INTO packages (id, slug, name, destination, keywords, description, duration_days, duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (30,'wo-ai-ni-harbin-20262027','Wo Ai Ni Harbin 2026–2027','Harbin, China','Harbin, China Wo Ai Ni Harbin 2026–2027','Airline: China Southern Airlines',6,NULL,1,'international','China Southern Airlines',NULL,'Roundtrip airfare via China Southern Airlines
23 KG check-in baggage with 5 KG hand carry
Private coach
Daily breakfast
Meals as specified
Fully loaded tours
5 nights hotel accommodation (based on twin sharing)
English-speaking guide
Filipino tour escort','PH travel tax
China visa
Tipping
Travel insurance');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (330,30,'2026-12-23','2026-12-28','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (330,1,'Departure surcharge',400.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (331,30,'2026-12-24','2026-12-29','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (331,1,'Departure surcharge',400.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (332,30,'2026-12-27','2027-01-01','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (332,1,'Departure surcharge',400.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (333,30,'2026-12-28','2027-01-02','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (333,1,'Departure surcharge',400.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (334,30,'2026-12-29','2027-01-03','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (334,1,'Departure surcharge',400.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (335,30,'2026-12-30','2027-01-04','Manila',6,NULL,NULL,'available');
INSERT INTO package_departure_surcharges (package_departure_id, rule_order, rule_label, amount, currency, surcharge_basis) VALUES (335,1,'Departure surcharge',400.0,'USD','per person');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (336,30,'2027-01-02','2027-01-07','Manila',6,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (337,30,'2027-01-03','2027-01-08','Manila',6,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (338,30,'2027-01-04','2027-01-09','Manila',6,NULL,NULL,'available');
INSERT INTO package_departures (id, package_id, depart_date, return_date, departure_city, duration_days, duration_nights, surcharge_note, status) VALUES (339,30,'2027-01-05','2027-01-10','Manila',6,NULL,NULL,'available');
INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis) VALUES (30,'Starting price',NULL,1888.0,'USD','per person');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (30,1,'Day 1',NULL,'Meals on board + Dinner','Departure from Manila; Arrival in Changchun');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (30,2,'Day 2',NULL,'Breakfast + Lunch + Dinner','Visit South Lake Park, The Hill Shopping Mall, Cultural Square & Geological Palace (exterior); Proceed to Jilin City; Visit Century Square & Catholic Church (exterior); Enjoy Windshield Tour of Songhua River');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (30,3,'Day 3',NULL,'Breakfast + Lunch + Dinner','Visit Rime Corridor; Visit China Snow Town (Zhongguo Xuexiang); Explore Xueyun Avenue; Visit Folk Museum & Fairy Tale Post Office; Photo stop at Great Stone Monument; Walk along Bangchuishan Wooden Boardwalk; Overnight in Snow Town');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (30,4,'Day 4',NULL,'Breakfast + Lunch + Dinner','Proceed to Yabuli-Xuexiang Service Station; Experience Ice & Snow Gallery; Enjoy Horse-Drawn Sledge Ride; Visit Weihu Village; Proceed to Harbin; Visit Flood Control Monument, Stalin Park, Saint Sophia Cathedral Square, & Central Street');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (30,5,'Day 5',NULL,'Breakfast + Lunch + Dinner','Enjoy Harbin Winter Swimming Performance; Visit Middle East Railway Bridge; Head to Polarland; Explore Ice & Snow World');
INSERT INTO package_itinerary_days (package_id, day_order, day_label, location, meals, activities) VALUES (30,6,'Day 6',NULL,'Breakfast + Meals on board','Transfer to airport; Departure in Harbin; Arrival in Manila');
