<?php
/**
 * Some pages have the original service copy saved in custom fields. Apply
 * the same corrections as the template to those unchanged values only.
 * Editors can replace the text as usual. Keep all output escaping in place.
 */
defined( 'ABSPATH' ) || exit;

function dp_service_copy( $value, $post_id, $field ) {
    // Never change data read by the editor, imports or maintenance commands.
    if ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
        return $value;
    }
    if ( ! is_string( $value ) || '' === $value || ! is_numeric( $post_id ) ||
         ! in_array( $field['type'] ?? '', array( 'text', 'textarea', 'wysiwyg' ), true ) ) {
        return $value;
    }

    static $by_template = array(
        'page-templates/page-chickenpox.php' => array(
            'Two injections given 4 to 8 weeks apart. Suitable from age 1 to 65.' =>
                'Two doses are needed. We check your age and the vaccine used to plan the interval. We assess people aged 1 to 65 for a first dose.',
            'Children born on or after 1 January 2020 are now offered the MMRV vaccine, which also covers chickenpox, free on the NHS through their GP surgery. If your child was born before 2020, or you are an adult up to 65 who has never had chickenpox, we offer the private vaccination. For children born on or after 1 January 2020, our pharmacist talks through the free NHS vaccine with you first.' =>
                'Children born on or after 1 January 2020 may be eligible for free NHS MMRV through their GP surgery. It also protects against chickenpox. If your child was born before 2020, or you are an adult up to 65 who has never had chickenpox, we offer the private vaccination. For children born on or after 1 January 2020, our pharmacist talks through the free NHS vaccine with you first.',
            'Price shown is per dose. A full course is two doses, given 4 to 8 weeks apart. Please ask our team if you have any questions about suitability.' =>
                'Price shown is per dose. A full course is two doses. We check your age and the vaccine used to plan the second dose, usually around six weeks later. Please ask our team if you have any questions about suitability.',
            'We book your second dose 4 to 8 weeks later to complete the course and lock in protection.' =>
                'We arrange your second dose according to your age and the vaccine used.',
            'Children born on or after 1 January 2020 are offered MMRV, which includes chickenpox, free through their GP surgery, and our pharmacist talks this through with you first. We provide the vaccine privately from age 1 to 65.' =>
                'Children born on or after 1 January 2020 may qualify for free NHS MMRV through their GP surgery, and our pharmacist talks this through with you first. We provide the vaccine privately from age 1 to 65.',
            'A full course is two doses, given 4 to 8 weeks apart. Each dose is priced individually. Two doses give better, longer-lasting protection than one.' =>
                'A full course is two doses. We check your age and the vaccine used to plan the second dose, usually around six weeks later. Each dose is priced individually. Two doses give better, longer-lasting protection than one.',
            'Children born on or after 1 January 2020 are offered the MMRV vaccine, which includes chickenpox, free on the NHS through their GP surgery. If you would still like a private chickenpox vaccine, our pharmacist will talk it through with you first, including how it fits around your child\'s NHS <a class="dp-text-link" href="' =>
                'Ask your GP surgery about free NHS MMRV first. For children born from 1 January 2020 to 31 August 2022, eligibility can depend on previous chickenpox, chickenpox vaccinations and whether any MMR doses are missing. If you would still like a private chickenpox vaccine, our pharmacist will talk it through with you first, including how it fits around your child\'s NHS <a class="dp-text-link" href="',
            'It\'s a live vaccine, so it isn\'t suitable during pregnancy, and pregnancy should be avoided for 1 month after the last dose. It also isn\'t suitable for people with a significantly weakened immune system, or anyone who has had a serious allergic reaction to a vaccine or to an ingredient such as neomycin or gelatine. We cannot give it at the pharmacy while you are breastfeeding. We\'ll check suitability before vaccinating.' =>
                'It\'s a live vaccine, so it isn\'t suitable during pregnancy, and pregnancy should be avoided for 1 month after the last dose. It also isn\'t suitable for people with a significantly weakened immune system, or anyone who has had a serious allergic reaction to a vaccine or to an ingredient such as neomycin or gelatine. We cannot give it at the pharmacy while you are breastfeeding. We check previous doses and cannot repeat a completed course. Anyone under 16 needs consent from a parent or legal guardian.',
        ),
        'page-templates/page-cholera.php' => array(
            'Cholera vaccination may be advised for some travellers at higher risk. Our pharmacist can assess your travel plans and advise whether it is suitable.' =>
                'Cholera vaccination may be advised for some travellers at higher risk. We are taking enquiries only. Please contact us for advice on your trip and where to get vaccinated.',
            'per dose (two-dose vaccine, £70 for 2 doses)' =>
                'per dose. This vaccine needs two doses from age 6 or three for children aged 2 to 5.',
            'A sachet mixed with water and drunk at the pharmacy — no injection required.' =>
                'The vaccine is mixed with water and taken as a drink.',
            'Two-dose vaccine: £35 per dose, so £70 for 2 doses; children aged 2 to 5 need three doses. Single-dose vaccine: £70. Our pharmacist will tell you the full price, including any further doses, before any vaccine is given.' =>
                'For the course at £35 per dose, people aged 6 and over need two doses (£70). Children aged 2 to 5 need three doses. The separate single dose vaccine costs £70. Our pharmacist will tell you the full price, including any further doses, before any vaccine is given.',
            'What to expect at your appointment' =>
                'What to discuss with our pharmacist',
            'A simple, friendly visit to our Denton clinic' =>
                'Ask us about your destination and travel dates.',
            'We give it privately, with no GP referral needed. You may also be able to get cholera vaccination free on the NHS after a risk assessment at your GP surgery.' =>
                'We are currently taking enquiries only. You may also be able to get cholera vaccination free on the NHS after a risk assessment at your GP surgery.',
        ),
        'page-templates/page-corporate.php' => array(
            'Workplace vaccination programmes for businesses across Denton and Greater Manchester. Tailored, flexible solutions for teams of any size — on-site at your workplace or here at our Denton clinic.' =>
                'Ask our Denton pharmacy about vaccination for your team. We check each person’s needs and confirm which services we can offer at your workplace after a premises assessment.',
            '50+' =>
                '1 to 1',
            'vaccines available' =>
                'assessments',
            'Protect your team and reduce absenteeism, with minimal disruption' =>
                'Plan a clinic around your team’s needs',
            'Our GPhC-registered clinical team delivers tailored vaccination programmes for businesses of any size. We work around your operations to keep disruption to a minimum, and provide full record-keeping for HR and compliance.' =>
                'Our pharmacy team will discuss your workplace, the risks staff may face and the services we can offer. Each employee has an individual assessment and decides whether to be vaccinated.',
            'Fewer Sick Days, Healthier Teams' =>
                'Planning your clinic',
            'Preventive vaccination reduces absenteeism and keeps your business running smoothly. We offer transparent pricing and written group quotes, plus full vaccination records for HR and compliance.' =>
                'We agree the practical arrangements with you and provide a written quote. We discuss personal health information directly with each employee.',
            'From first call to fully vaccinated team' =>
                'From your first call to individual appointments',
        ),
        'page-templates/page-dengue.php' => array(
            'Dengue vaccination may be considered for people aged 4 and over who have had dengue before. Our pharmacist checks your history and travel plans first.' =>
                'Dengue vaccination may be considered for people aged 4 and over who have had dengue before. We are taking enquiries only. Please contact us for advice on your trip and where to get vaccinated.',
            'Dengue fever is a viral infection spread by mosquitoes in many tropical and subtropical areas, including Asia, Africa, the Caribbean, Central and South America and the Pacific Islands. The dengue vaccine is a live attenuated vaccine, given as 2 doses, 3 months apart. To have both doses before you travel, book your first dose at least 3 months before you go. If your trip is sooner, you may not be able to have both doses before you leave. Our pharmacist can talk this through with you.' =>
                'Dengue fever is a viral infection spread by mosquitoes in many tropical and subtropical areas, including Asia, Africa, the Caribbean, Central and South America and the Pacific Islands. The dengue vaccine is a live attenuated vaccine, given as 2 doses, 3 months apart. Allow at least 3 months for both doses before travel. If your trip is sooner, you may not be able to have both doses before you leave. Our pharmacist can talk this through with you.',
            'The 2 doses are 3 months apart, so book early.' =>
                'The 2 doses are 3 months apart, so seek advice early.',
            'What to expect at your appointment' =>
                'What to discuss with our pharmacist',
            'Dengue vaccination is not on the NHS list of free travel vaccinations, so for travel we offer it privately. You do not need a GP referral.' =>
                'Dengue vaccination is not on the NHS list of free travel vaccinations, and we are currently taking enquiries only.',
        ),
        'page-templates/page-dtp.php' => array(
            'Denton Pharmacy offers the combined diphtheria, tetanus and polio travel booster. Our pharmacist can review your vaccination history and travel plans and advise whether a booster is needed.' =>
                'Our private travel booster is for people aged 6 or over who have completed all five doses and had their last dose more than 10 years ago. We check for reports of wild polio or a need for tetanus protection on your route. We cannot give this booster during pregnancy. Anyone under 16 needs consent from a parent or guardian. Our pharmacist can review your vaccination history and travel plans and advise whether a booster is needed.',
        ),
        'page-templates/page-hair-loss.php' => array(
            'Prescription-only treatment for men aged 18 and over, if suitable' =>
                'Assessment for male pattern hair loss from age 18',
            'Some hair loss treatments are prescription-only medicines. You do not need to bring a prescription: our pharmacist can supply a prescription-only treatment after a face-to-face consultation, for men aged 18 and over, and only if it is suitable for you. Other options can be bought from a pharmacy without a prescription, and we still recommend talking to our pharmacist first.' =>
                'Some hair loss treatments are prescription-only medicines. You do not need to bring a prescription. Men aged 18 and over can book a consultation for male pattern hair loss. Our pharmacist checks your age and suitability in person before deciding whether to supply treatment. Other options can be bought from a pharmacy without a prescription, and we still recommend talking to our pharmacist first.',
            'Tell your doctor promptly about any breast changes, such as lumps, pain, swelling or nipple discharge. Women who are pregnant or may become pregnant should not handle crushed or broken tablets. The tablet can lower the result of a PSA blood test, so tell your doctor you take it if you have this test.' =>
                'Tell your doctor promptly about any breast changes, such as lumps, pain, swelling or nipple discharge. If you are pregnant, do not handle the tablets. If you could become pregnant, do not handle crushed or broken tablets. The tablet can lower the result of a PSA blood test, so tell your doctor you take it if you have this test.',
        ),
        'page-templates/page-hepatitis-b-occupational.php' => array(
            'Per dose, or a full course of 3 or 4 doses. Adult and child rates.' =>
                'Per dose, or a full course of 3 or 4 doses. Children must be at least 6 months old. Anyone under 16 needs consent from a parent or guardian. We cannot give this vaccine during pregnancy, for chronic kidney failure, while on a kidney transplant programme or haemodialysis, or after possible exposure. Seek urgent medical advice after possible exposure.',
        ),
        'page-templates/page-hepatitisa.php' => array(
            'Protect your liver health before travelling with our hepatitis A vaccination service in Denton, Manchester. A two-dose course giving up to 25 years of protection, for both adults and children aged 1 and over.' =>
                'We assess adults and children from age 1 for hepatitis A vaccination in Denton. Please check with us before booking for a child aged 1. A full course of two doses can protect you for up to 25 years.',
            'Hepatitis A is a contagious liver infection, spread through contaminated food or water, or close contact with someone who\'s infected. It\'s more common across South Asia, Southeast Asia, Africa, and Central and South America. The vaccine is given as an injection into the upper arm — one dose first, then a booster 6 to 12 months later for protection lasting up to 25 years.' =>
                'Hepatitis A is a contagious liver infection, spread through contaminated food or water, or close contact with someone who\'s infected. It\'s more common across South Asia, Southeast Asia, Africa, and Central and South America. The vaccine is usually given as an injection into the upper arm — one dose first, then a booster 6 to 12 months later for protection lasting up to 25 years.',
            'We can book the age-appropriate vaccine for both adults and children aged 1 and over. Choose the calendar that suits you below.' =>
                'For children under 16, a parent or legal guardian must attend and give consent.',
            'Vaccination is one dose after your first jab lowers your risk substantially, but it\'s still worth being careful with food, water and hand hygiene while travelling — especially before your second dose.' =>
                'Your first dose reduces your risk, but it\'s still worth being careful with food, water and hand hygiene while travelling — especially before your second dose.',
            'Recommended for travellers to higher-risk regions, aged 1 and over' =>
                'Assessment from age 1 for travellers at risk',
            'Given in the upper arm — most people feel only a brief scratch.' =>
                'The injection is usually given in the upper arm. Young children may have it in the thigh.',
        ),
        'page-templates/page-hepatitisb.php' => array(
            'Hepatitis B vaccination is also recommended for people needing medical or dental treatment abroad, healthcare and laboratory workers, and anyone with an increased personal risk — not just travellers to higher-risk regions.' =>
                'Our private service is for people at risk through travel to areas of intermediate or high risk, or through work. We cannot give this vaccine during pregnancy or after a possible exposure. Seek urgent medical advice after possible exposure.',
            'Recommended for travellers and anyone with an increased personal risk' =>
                'For people at risk through travel or work',
            'Given the same day at your first appointment, in the upper arm.' =>
                'If suitable, the first dose is usually given in the upper arm. Young children may have it in the thigh.',
            'We book your remaining doses to complete the full course on time before you travel.' =>
                'We plan your remaining doses, including any you need after you return.',
            'The same three-dose schedule as adults. Use the "Child" option on the booking calendar below to get the age-appropriate appointment.' =>
                'Children must be at least 6 months old. Anyone under 16 needs consent from a parent or guardian. The standard course is 3 doses. An accelerated course needs 4 doses, including the last one at 12 months.',
            'Yes. The accelerated course is 4 doses: at 0, 1 and 2 months, with the fourth dose at 12 months completing the course. For adults, a very rapid course of 3 doses over 3 weeks (days 0, 7 and 21), with a fourth dose at 12 months, may be possible. Contact us to discuss your travel dates.' =>
                'Yes. The accelerated course is 4 doses: at 0, 1 and 2 months, with the fourth dose at 12 months completing the course. For adults aged 18 or over, a very rapid course of 3 doses over 3 weeks (days 0, 7 and 21), with a fourth dose at 12 months, may be possible. Contact us to discuss your travel dates.',
        ),
        'page-templates/page-hpv.php' => array(
            'Pricing depends on age and the number of doses needed. Please contact us on 0161 336 2548 for current HPV vaccination pricing. Note: the NHS HPV vaccination programme covers eligible young people up to age 25 via school or GP. If you are over 25, or missed out and are no longer eligible on the NHS, our private service is available with no referral needed.' =>
                'Pricing depends on age and the number of doses needed. Please contact us on 0161 336 2548 for current HPV vaccination pricing. If you missed your school dose, ask your GP about free NHS vaccination before your 25th birthday. Other NHS routes are available for some adults. Our private service is for ages 9 to 45, after a suitability check.',
        ),
        'page-templates/page-japaneseencephalitis.php' => array(
            'Japanese encephalitis is spread by Culex mosquitoes, mainly in rural and agricultural parts of Asia, and can cause serious brain inflammation. The standard primary course is two doses 28 days apart. A shorter schedule may be suitable after assessment. Aim to finish both doses at least one week before possible exposure.' =>
                'Japanese encephalitis is spread by Culex mosquitoes, mainly in rural and agricultural parts of Asia, and can cause serious brain inflammation. The standard primary course is two doses 28 days apart. A shorter schedule may be suitable for adults aged 18 to 65 after assessment. Aim to finish both doses at least one week before possible exposure.',
            'Price is per dose. This is a private travel vaccination. Ask our pharmacist about course timing if you are travelling soon.' =>
                'Price is per dose. Our private service starts at age 1. Anyone under 16 needs consent from a parent or guardian. We cannot offer this vaccine during pregnancy or breastfeeding. Ask our pharmacist about timing if you are travelling soon.',
            'Given the same day at your first appointment, in the upper arm.' =>
                'If suitable, the first dose is usually given in the upper arm. Young children may have it in the thigh.',
        ),
        'page-templates/page-meningitis-acwy.php' => array(
            'Price is £39 per dose. For Hajj or Umrah, the vaccine must be given at least 10 days before you arrive in Saudi Arabia, so book in good time. We cannot give this vaccine privately during pregnancy or while breastfeeding. For our private service, anyone under 16 needs consent from a parent or legal guardian. Booking for a child under 2, or do you take blood thinners? Please call us before booking so we can check whether we can help.' =>
                'Price is £39 per dose. For Hajj or Umrah, the vaccine must be given at least 10 days before you arrive in Saudi Arabia, so book in good time. We cannot give this vaccine privately during pregnancy or while breastfeeding. For our private service, anyone under 16 needs consent from a parent or legal guardian. We cannot give this vaccine privately to babies under 6 months. Please call before booking for a child under 2 or if you take blood thinners, so we can check the vaccine and timing.',
        ),
        'page-templates/page-meningitis-b.php' => array(
            'Our private service is available from 12 months of age for people at increased risk, such as students, people living in shared accommodation and people in regular contact with high-risk groups. Our pharmacist will check it\'s suitable for you. A child who missed NHS doses may be able to have it privately if our pharmacist confirms they are at increased risk. Children under 2 who missed NHS doses can catch up free at their GP surgery. Choose this route if you are not eligible for the free NHS offer or prefer a private appointment.' =>
                'Our private service is for people aged 12 months to 65 years at increased risk, such as students, people living in shared accommodation and people in regular contact with high-risk groups. Our pharmacist will check it\'s suitable for you. A child who missed NHS doses may be able to have it privately if our pharmacist confirms they are at increased risk. Children under 2 who missed NHS doses can catch up free at their GP surgery. Choose this route if you are not eligible for the free NHS offer or prefer a private appointment.',
            'Warning signs include fever, a severe headache, a stiff neck, dislike of bright light and a rash that does not fade when pressed with a glass. In babies, look for a high-pitched cry, floppiness or refusing feeds. If you suspect meningitis, seek urgent medical help. Vaccination helps prevent meningitis B.' =>
                'Warning signs include fever, a severe headache, a stiff neck, dislike of bright light and a rash that does not fade when pressed with a glass. In babies, look for a high-pitched cry, floppiness or refusing feeds. If you suspect meningitis, call 999 or go to A&E immediately. Do not wait for a rash.',
        ),
        'page-templates/page-mmr.php' => array(
            'Protect against measles, mumps and rubella with our private vaccination service in Denton, Manchester. One combined vaccine, given as a two-dose course, for children and for adults whose vaccination history is incomplete or uncertain. Children born on or after 1 January 2020 are now offered the MMRV vaccine (which also covers chickenpox) free on the NHS through their GP surgery, in place of MMR. If you or your child were born on or before 31 December 2019 and missed one or both MMR doses, you can also get them free on the NHS through your GP surgery.' =>
                'Protect against measles, mumps and rubella with our private vaccination service in Denton, Manchester. One combined vaccine, given as a two-dose course, for children and for adults whose vaccination history is incomplete or uncertain. For children born from 1 January 2020 who need to catch up, the NHS offers MMRV through their GP surgery. This also covers chickenpox. If you or your child were born on or before 31 December 2019 and missed one or both MMR doses, you can also get them free on the NHS through your GP surgery.',
            'If suitable, a single dose is £29, or £58 for the full two-dose course. For adults and children aged 18 months or over, the second dose is at least 4 weeks after the first. For children under 18 months, our pharmacist plans the second dose so the course counts as complete, usually at least 3 months later.' =>
                'If suitable, a single dose is £29, or £58 for the full two-dose course. For adults and children aged 18 months or over, the second dose is at least 4 weeks after the first. For a child under 18 months, speak to your GP about the NHS MMRV schedule. Please check with us before booking private MMR.',
        ),
        'page-templates/page-pneumonia.php' => array(
            'Protect yourself with our pneumonia vaccination service in Denton, Manchester. A single injection recommended for adults 65 and over, those with certain health conditions, or anyone wanting private protection — before travel or any time.' =>
                'We assess adults and children from age 2 for private pneumococcal vaccination in Denton. Our pharmacist checks your health and vaccination history. If you are 65 or over or have certain health conditions, ask your GP about free NHS vaccination first.',
            'dose needed' =>
                'dose for most adults',
            'The pneumococcal vaccine protects against Streptococcus pneumoniae, a bacteria that can cause pneumonia and other serious infections. It\'s given as a single injection into the upper arm, and most adults only need the one dose — though some higher-risk individuals may be advised to have a second. Protection can last for many years.' =>
                'Pneumococcal bacteria can cause pneumonia and other serious infections. Most adults need one injection. Your vaccination history and health conditions help us check which vaccine is suitable and whether you need another dose.',
            'Especially Relevant From 65' =>
                'NHS vaccination',
            'Recommended for adults 65 and over, and those with certain chronic health conditions.' =>
                'People aged 65 and over and some people with health conditions can get vaccinated free on the NHS.',
            'If you\'d like the pneumococcal vaccine and would rather not wait or go through your GP, we offer it privately here — quick, convenient, and with no referral needed.' =>
                'You do not need a GP referral for a private assessment. Please bring your vaccination record if you have it.',
            'Especially recommended for older adults and those with certain health conditions' =>
                'The private service starts with an assessment from age 2. Being eligible for an assessment does not mean you need another dose.',
            'This is a private vaccination service — please ask our team about eligibility criteria if you\'d like to check other routes to accessing this vaccine.' =>
                'Please tell us about any previous pneumococcal vaccines. We cannot vaccinate you privately during pregnancy, while breastfeeding, during chemotherapy or radiotherapy, or within three months of finishing either treatment.',
            'Suitable for Most Adults' =>
                'Who can be assessed?',
            'Especially relevant from 65, or with certain chronic health conditions — we\'ll advise on suitability.' =>
                'We assess adults and children from age 2. Children under 16 need consent from a parent or legal guardian.',
            'Some people may be able to access this vaccine through the NHS depending on their circumstances. Speak to your GP practice about that route, or book with us here for a straightforward private appointment with no referral needed.' =>
                'Yes, if you are aged 65 or over or have certain health conditions. Children are also offered pneumococcal vaccination as part of their routine NHS vaccinations. Ask your GP surgery which doses you need.',
        ),
        'page-templates/page-prices.php' => array(
            'For people at increased risk, from 12 months. At least 2 doses; 3 for a child who starts under 2 with no earlier doses.' =>
                'For people aged 12 months to 65 years at increased risk. At least 2 doses. A child starting under 2 with no previous doses needs 3 in total.',
            'Standard: 3 doses at 0, 1 and 6 months. Accelerated: 4 doses at 0, 1, 2 and 12 months. Very rapid, for adults: days 0, 7 and 21, plus a 4th dose at 12 months.' =>
                'Standard: 3 doses at 0, 1 and 6 months. Accelerated: 4 doses at 0, 1, 2 and 12 months. Very rapid for adults aged 18 or over on days 0, 7 and 21, plus a 4th dose at 12 months.',
            '2 or 3 doses depending on age' =>
                '1, 2 or 3 doses depending on age and immune status',
            '3 capsules on days 0, 2 and 4' =>
                'From age 5 if suitable. Take one capsule on alternate days for 3 doses.',
            '3 doses. Standard: days 0, 7 and 28 (the third dose can be from day 21 if time is short). Accelerated: days 0, 3 and 7. A fourth dose at one year completes the accelerated course if you will keep travelling to high-risk areas, and is extra. Accelerated is for adults aged 18 to 65 only.' =>
                '3 doses. Standard: days 0, 7 and 28 (the third dose can be on day 21 if time is short). Accelerated: days 0, 3 and 7. A fourth dose at one year completes the accelerated course if you will keep travelling to high-risk areas, and is extra. Accelerated is for adults aged 18 to 65 only.',
        ),
        'page-templates/page-rabies.php' => array(
            'Protect yourself before travelling with our rabies pre-exposure vaccination service in Denton, Manchester. Most people have the standard three-dose course. If you are an adult aged 18 to 65 and there is not enough time for it before you travel (usually less than 3 weeks), an accelerated course gives the first 3 doses within one week.' =>
                'Our private rabies vaccination service is for people at risk before travel, from age 1. Anyone under 16 needs consent from a parent or guardian. We cannot vaccinate during pregnancy or breastfeeding. Ask us early so we can check the dates of your trip.',
            'Pre-exposure protection that buys vital time if you are ever bitten or scratched' =>
                'Vaccination can simplify treatment, but a bite or scratch still needs urgent medical attention',
            'Rabies attacks the central nervous system and is almost always fatal once symptoms appear. It spreads through bites, scratches or saliva from infected animals, and dogs cause up to 99% of human cases worldwide. Pre-exposure vaccination is a three-dose course. Standard: days 0, 7 and 28 (the third dose can be from day 21 if time is short). Accelerated: days 0, 3 and 7. A fourth dose at one year completes the accelerated course if you will keep travelling to high-risk areas, and is extra. The accelerated course is only for adults aged 18 to 65 who cannot fit in the standard course. Most travellers do not need routine boosters. Ask us about a single booster if your course was over a year ago and you are travelling to a high-risk area again. It doesn\'t remove the need for medical care if you\'re bitten, but it simplifies the treatment you\'d need and buys valuable time in areas where care may be harder to reach.' =>
                'Rabies attacks the central nervous system and is almost always fatal once symptoms appear. It spreads through bites, scratches or saliva from infected animals, and dogs cause up to 99% of human cases worldwide. Pre-exposure vaccination is a three-dose course. Standard: days 0, 7 and 28 (the third dose can be on day 21 if time is short). Accelerated: days 0, 3 and 7. A fourth dose at one year completes the accelerated course if you will keep travelling to high-risk areas, and is extra. The accelerated course is only for adults aged 18 to 65 who cannot fit in the standard course. Most travellers do not need routine boosters. Ask us about a single booster if your course was over a year ago and you are travelling to a high-risk area again. Vaccination can simplify treatment. Seek urgent medical help immediately after any bite or scratch, even if vaccinated.',
            ': 3 doses on days 0, 7 and 28, with the third dose from day 21 if time is short (£70 per dose).' =>
                ': 3 doses on days 0, 7 and 28, with the third dose on day 21 if time is short (£70 per dose).',
            'Both courses are 3 doses: £210 in total for the standard course (£70 per dose) or £255 for the accelerated course (£85 per dose). The accelerated course is only for adults aged 18 to 65. A fourth dose at one year completes the accelerated course if you will keep travelling to high-risk areas, and is extra. The travel health consultation is free. Our pharmacist will confirm which course is right for you at your first appointment.' =>
                'The first 3 doses cost £210 on the standard schedule (£70 per dose) or £255 on the accelerated schedule (£85 per dose). The accelerated course is only for adults aged 18 to 65. A fourth dose at one year completes the accelerated course if you will keep travelling to high-risk areas, and is extra. The travel health consultation is free. Our pharmacist will confirm which course is right for you at your first appointment.',
            '3 doses: days 0, 7 and 28 (third dose from day 21 if time is short)' =>
                '3 doses: days 0, 7 and 28 (third dose on day 21 if time is short)',
            'Prices shown are per dose. Both courses are 3 doses. The accelerated course also needs a 4th dose at one year if you keep travelling to high-risk areas. Rabies vaccination is not routinely available on the NHS for travel purposes. Our pharmacist will confirm which schedule is right for you at your first appointment.' =>
                'Prices shown are per dose. Both schedules start with 3 doses. The accelerated course also needs a 4th dose at one year if you keep travelling to high-risk areas. Rabies vaccination is not routinely available on the NHS for travel purposes. Our pharmacist will confirm which schedule is right for you at your first appointment.',
            'We talk through your itinerary and confirm the course timing works for your trip.' =>
                'We check how much time you have before possible exposure. You may not be fully protected by the time you travel.',
            'Given the same day at your first appointment, in the upper arm.' =>
                'If suitable, the first dose is usually given in the upper arm. Young children may have it in the thigh.',
            'Children can have the standard course, which is worth considering given their higher bite risk.' =>
                'Our standard schedule can be considered for children aged 1 and over after assessment. Anyone under 16 needs consent from a parent or guardian.',
            'Ideally book at least 4 weeks ahead so you can complete the standard course (days 0, 7 and 28, or day 21 for the third dose if time is short). If you have less than 3 weeks and are aged 18 to 65, the accelerated course (days 0, 3 and 7) gives the first 3 doses within a week, so it\'s still worth getting in touch at short notice.' =>
                'Contact us as early as possible. The standard course is on days 0, 7 and 21 or 28. If you leave soon, call us before booking. We will check whether there is enough time before possible exposure, even with an accelerated schedule.',
            'Yes, for adults aged 18 to 65 who cannot fit in the standard course. The accelerated course is 3 doses on days 0, 3 and 7 at £85 per dose, plus a further dose at one year if you will keep travelling to high-risk areas. The standard course is days 0, 7 and 28 at £70 per dose. Tell us your travel dates and our pharmacist will confirm which schedule is right for you.' =>
                'It may be possible for adults aged 18 to 65 who cannot fit in the standard course. Ask us to check your dates before booking. The accelerated course is 3 doses on days 0, 3 and 7 at £85 per dose, plus a further dose at one year if you will keep travelling to high-risk areas. The standard course is days 0, 7 and 28 at £70 per dose. Tell us your travel dates and our pharmacist will confirm which schedule is right for you.',
        ),
        'page-templates/page-shingles.php' => array(
            'Protect yourself against shingles with our private vaccination service in Denton, Manchester. A two-dose vaccination course, recommended for adults from the age of 50, that reduces the risk of shingles and the painful nerve problems it can cause.' =>
                'Protect yourself against shingles with our private vaccination service in Denton, Manchester. Two doses help reduce the risk of shingles and lasting nerve pain. We offer vaccination from age 50 and to some younger adults after a suitability check.',
            'Price is £199 per dose, so the full two-dose course is £398. Both doses are required for maximum protection and are given 8 weeks to 6 months apart. No booster is currently recommended after completing the course. Please ask our team if you have any questions about suitability.' =>
                'Price is £199 per dose, so the full two-dose course is £398. We usually give the doses two months apart, or two to six months apart if needed. No booster is currently recommended after completing the course. Please ask our team if you have any questions about suitability.',
        ),
        'page-templates/page-tbe.php' => array(
            'A vaccine course for anyone spending time outdoors in forested, tick-active regions' =>
                'For travellers at risk of tick bites in affected areas',
            'Tick-borne encephalitis (TBE) is a serious viral infection of the brain and central nervous system, spread through the bite of infected Ixodes ticks in forested and rural areas across Europe, Russia and parts of Asia. There\'s no specific antiviral treatment, so prevention matters. The standard course is 3 doses over 9 to 12 months, giving around 3 years\' protection. An accelerated 2-dose course is also available if you\'re travelling sooner, with the third dose given later.' =>
                'Tick-borne encephalitis (TBE) is a serious viral infection of the brain and central nervous system, spread through the bite of infected Ixodes ticks in forested and rural areas across Europe, Russia and parts of Asia. There\'s no specific antiviral treatment, so prevention matters. Both schedules need 3 doses. The second is usually given 1 to 3 months after the first, or 14 days later on the accelerated schedule. The third is due 5 to 12 months after the second.',
            '3 doses over 9–12 months, or an accelerated 2-dose schedule before travel with a third dose later.' =>
                'Both schedules need 3 doses. The accelerated schedule brings the second dose forward to day 14.',
            'Child: £50 per dose. Adult: £55 per dose. Standard course is 3 doses over 9–12 months; an accelerated 2-dose schedule is available before travel, with a third dose later. Not routinely available on the NHS for travel purposes.' =>
                'Child: £50 per dose. Adult: £55 per dose. Both schedules require 3 doses. The third is due 5 to 12 months after the second. Not routinely available on the NHS for travel purposes.',
            'Given the same day at your first appointment, in the upper arm.' =>
                'If suitable, the first dose is usually given in the upper arm. Young children may have it in the thigh.',
            'The standard course is 3 doses over 9 to 12 months. The accelerated course gives 2 doses before you travel (day 0 and day 14), with a third dose later at 5 to 12 months — useful if you don\'t have as much time before your trip.' =>
                'The second dose is given 1 to 3 months after the first on the standard schedule, or after 14 days on the accelerated schedule. Both need a third dose 5 to 12 months after the second. You may not be fully protected if you have not completed the course at least 14 days before exposure.',
            'It depends on your itinerary — children travelling to the same forested or rural regions can be vaccinated too. Use the "Child" option on the booking calendar below.' =>
                'We can assess children from age 1 if their trip puts them at risk. Anyone under 16 needs consent from a parent or guardian. We cannot offer this vaccine during pregnancy or breastfeeding.',
        ),
        'page-templates/page-travel-brazil.php' => array(
            'Expert advice and vaccinations for your Brazil trip. Yellow Fever, Dengue, and more. Get protected with Denton\'s specialists.' =>
                'Planning a trip to Brazil? Ask our pharmacist about yellow fever, other travel vaccinations and avoiding mosquito bites.',
            'Rio, São Paulo, and most coastal cities have low malaria risk, but Dengue is present.' =>
                'Malaria risk is very low in Rio de Janeiro and São Paulo and low in the Amazon basin. Avoid mosquito bites throughout your trip.',
        ),
        'page-templates/page-travel-cape-verde.php' => array(
            'Certificate required if arriving from a country with risk of Yellow Fever transmission.' =>
                'A certificate is required for travellers aged 1 year or over arriving from a country with a risk of yellow fever transmission.',
        ),
        'page-templates/page-travel-health.php' => array(
            'Available' =>
                'Travel vaccines',
            'Vaccinations' =>
                'and advice',
            'All Travel Vaccinations' =>
                'Travel vaccination advice',
            'ALL VACCINATIONS' =>
                'TRAVEL HEALTH',
            'Meet with our pharmacist to discuss your itinerary and health history. We will administer necessary vaccinations and provide personalised health advice.' =>
                'Our pharmacist will review your itinerary and health history and check which vaccines are suitable and available. We are taking enquiries only for cholera and dengue vaccination.',
            'Leave with your vaccination record card, any necessary medication such as antimalarials, and the peace of mind that you are fully protected.' =>
                'Your pharmacist will explain when any vaccinations start to offer protection, whether you need further doses and what precautions to take on your trip.',
            'Full range of travel vaccinations including yellow fever, rabies, typhoid and more, administered by our expert pharmacist.' =>
                'Our pharmacist can assess your need for yellow fever, rabies, typhoid and other travel vaccines.',
            'From expert consultations to all vaccinations and official certificates' =>
                'Ask us about vaccinations, travel advice and certificates. We are taking enquiries only for cholera and dengue.',
        ),
        'page-templates/page-travel-india.php' => array(
            'Low Malaria Risk' =>
                'Where tablets are advised',
            'Areas above 2000m (Himachal Pradesh, Jammu & Kashmir, Sikkim) are generally low risk.' =>
                'Malaria prevention tablets are recommended for Mizoram, Odisha and Tripura. Risk is low elsewhere in India, except in the Lakshadweep islands, where there is no malaria risk. Ask us about your route.',
        ),
        'page-templates/page-travel-kenya.php' => array(
            'Low Risk Areas' =>
                'Very low risk areas',
            'Nairobi and areas above 2500m have lower risk, but awareness is still key.' =>
                'Malaria risk is very low in the city of Nairobi and the highlands above 2,500 metres. Avoid mosquito bites.',
        ),
        'page-templates/page-travel-thailand.php' => array(
            'Malaria risk exists near borders with Myanmar, Cambodia, and Laos. Antimalarials may be needed.' =>
                'Malaria risk is low in rural forested areas along the borders with Myanmar, Cambodia and Laos. Avoid bites. Tablets may be considered in exceptional cases after specialist advice.',
            'Bangkok, Phuket, Chiang Mai, and Koh Samui are generally low risk for malaria.' =>
                'There is no malaria risk in Bangkok, Chiang Mai or Koh Samui. Risk is very low in Phuket. Avoid bites throughout your trip.',
            'Low Malaria Risk' =>
                'City and island risks',
        ),
        'page-templates/page-travel-vietnam.php' => array(
            'Malaria risk is low in major cities and coastal resorts but present in rural areas. Dengue fever is a risk nationwide.' =>
                'There is no malaria risk in the major cities. Some rural areas have a low risk. Dengue fever is a risk nationwide.',
            'Hanoi, Ho Chi Minh City, Da Nang, Hoi An, Nha Trang, and Phu Quoc.' =>
                'These include Hanoi, Ho Chi Minh City, the coast north of Nha Trang and Phu Quoc Island.',
            'Rural highland areas. Antimalarials may be recommended.' =>
                'In rural areas with low risk, avoid bites. Tablets may be considered in exceptional cases after specialist advice.',
            'Low Risk Areas' =>
                'Areas without malaria risk',
        ),
        'page-templates/page-typhoid.php' => array(
            'Protect yourself before travelling with our typhoid vaccination service in Denton, Manchester. Choose between a single injection or oral capsules — both give around 3 years\' protection for travel to South Asia, Southeast Asia, Africa and beyond.' =>
                'Protect yourself before travelling with our typhoid vaccination service in Denton, Manchester. Our pharmacist checks suitability for the injection from age 2 or capsules from age 5.',
            'Two formats, similar protection — pick whichever suits you better' =>
                'Your age, medicines and health affect which option is suitable',
            'Choose Injection or Oral Capsules' =>
                'Injection or oral capsules',
            'Both give similar protection — the right choice comes down to personal preference' =>
                'The injection is for ages 2 and over and the capsules for ages 5 and over. Anyone under 16 needs consent from a parent or guardian. We cannot give either vaccine during pregnancy.',
            'Both give similar protection for around 3 years, so it largely comes down to preference. The injection is quicker (one visit, done), while the capsules avoid a needle but need three doses taken on alternate days.' =>
                'The injection is an option from age 2 and capsules from age 5. Our pharmacist checks your health, medicines and travel dates. If both are suitable, we can discuss your preference.',
            'The injection should ideally be given at least 2 weeks before you travel. The capsule course should be completed at least a week before travel. Earlier is always better to give full immunity time to develop.' =>
                'The injection should ideally be given at least 2 weeks before you travel. The capsule course should be completed at least a week before travel. Neither option gives complete protection.',
            'Choose injection or capsules, then pick a time that suits you at our Denton clinic' =>
                'Check which option is suitable, then pick a time that suits you at our Denton clinic',
        ),
        'page-templates/page-whoopingcough.php' => array(
            'We offer private whooping cough vaccination at our pharmacy in Denton, Manchester. Speak to a pharmacist if you are unsure whether it is suitable for you.' =>
                'We offer private whooping cough vaccination at our pharmacy in Denton, Manchester. Our private booster is for people aged 10 or over who need one and completed their primary course more than five years ago. Under 16s need consent from a parent or legal guardian. If you are pregnant, please see your NHS midwife or GP instead.',
            'Free on the NHS for pregnant women and as part of the childhood schedule; otherwise we offer it privately with no referral needed.' =>
                'The NHS offers this vaccine in pregnancy and as part of the childhood schedule. We only give private boosters after checking your vaccination history and suitability.',
        ),
        'page-templates/page-yellow-fever.php' => array(
            'Yellow fever vaccination must be given at least 10 days before travel. The certificate becomes valid 10 days after vaccination. We recommend booking as early as possible to ensure you\'re protected before your departure.' =>
                'A first certificate becomes valid 10 days after vaccination. Please seek travel advice as early as possible. If you have been vaccinated before, ask our pharmacist to check your certificate.',
            'Just one dose provides lifelong protection for most people. The certificate becomes valid 10 days after vaccination.' =>
                'Just one dose provides lifelong protection for most people. A first certificate becomes valid 10 days after vaccination.',
            'Valid for life under WHO guidelines. However, some countries may have specific requirements—we\'ll advise based on your destination.' =>
                'A valid yellow fever certificate lasts for life. We can check whether you need one for your route.',
            'Even if not mandatory, vaccination is strongly recommended for your protection when visiting areas where yellow fever is present.' =>
                'Even if proof is not required, vaccination may be recommended after we check your route and medical history.',
            'Suitable for travellers aged 9 months and older. Not recommended during pregnancy or breastfeeding.' =>
                'Our private service covers ages 9 months to 85 years after assessment. Anyone under 16 needs consent from a parent or guardian. From age 60, we only consider vaccination if your trip involves a significant, unavoidable risk of yellow fever transmission. A certificate requirement alone is not enough. We cannot vaccinate you if you are pregnant, breastfeeding a baby under 9 months or have had MMR in the past 28 days. If you are breastfeeding an older baby, please ask us for advice before booking.',
            'Only one injection needed for lifetime protection. No booster doses required for most travellers.' =>
                'One dose gives lifelong protection for most travellers. Some people who remain at risk may need another dose.',
            'For most people, the yellow fever certificate is valid for life following a single dose. This is the WHO standard since 2016. However, some individuals may need a booster—we\'ll advise based on your circumstances.' =>
                'A yellow fever certificate is valid for life once it takes effect. This is the WHO standard since 2016. However, some individuals may need a booster—we\'ll advise based on your circumstances.',
            'Vaccine must be given at least 10 days before travel to allow immunity to develop. Certificate becomes valid after 10 days.' =>
                'Vaccine must be given at least 10 days before travel to allow immunity to develop. A first certificate becomes valid after 10 days.',
            'Age 9 Months & Older' =>
                'Ages 9 months to 85 years',
        ),
    );

    $template = get_page_template_slug( (int) $post_id );
    if ( ! isset( $by_template[ $template ] ) ) {
        return $value;
    }
    $text = trim( html_entity_decode( $value, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
    if ( 'page-templates/page-travel-health.php' === $template ) {
        // These heading fragments can also be used as unrelated card labels.
        $headings = array(
            'Available'    => 'th_vaccines_title_highlight',
            'Vaccinations' => 'th_vaccines_title_rest',
        );
        if ( isset( $headings[ $text ] ) && ( $field['name'] ?? '' ) !== $headings[ $text ] ) {
            return $value;
        }
    }
    return $by_template[ $template ][ $text ] ?? $value;
}

// Run before ACF adds paragraph and line break markup to textarea fields.
add_filter( 'acf/format_value', 'dp_service_copy', 5, 3 );
