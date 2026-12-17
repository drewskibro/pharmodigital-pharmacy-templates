<?php
/**
 * Some pages have the original service copy saved in custom fields. Apply
 * the same corrections as the template to those unchanged values only.
 * Editors can replace the text as usual. Keep all output escaping in place.
 */
defined( 'ABSPATH' ) || exit;

function bp_service_copy( $value, $post_id, $field ) {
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
            'Children born on or after 1 January 2020 are offered the MMRV vaccine, which includes chickenpox, free on the NHS through their GP surgery. If you would still like a private chickenpox vaccine, our pharmacist will talk it through with you first, including how it fits around your child\'s NHS MMR or MMRV doses. Children due MMRV in the routine NHS schedule should still have it on time.' =>
                'Ask your GP surgery about free NHS MMRV first. For children born from 1 January 2020 to 31 August 2022, eligibility can depend on previous chickenpox, chickenpox vaccinations and whether any MMR doses are missing. If you would still like a private chickenpox vaccine, our pharmacist will talk it through with you first, including how it fits around your child\'s NHS MMR or MMRV doses. Children due MMRV in the routine NHS schedule should still have it on time.',
            'It\'s a live vaccine, so it isn\'t suitable during pregnancy, and pregnancy should be avoided for 1 month after the last dose. It also isn\'t suitable for people with a significantly weakened immune system, or anyone who has had a serious allergic reaction to a vaccine or to an ingredient such as neomycin or gelatine. We cannot give it at the pharmacy while you are breastfeeding. We\'ll check suitability before vaccinating.' =>
                'It\'s a live vaccine, so it isn\'t suitable during pregnancy, and pregnancy should be avoided for 1 month after the last dose. It also isn\'t suitable for people with a significantly weakened immune system, or anyone who has had a serious allergic reaction to a vaccine or to an ingredient such as neomycin or gelatine. We cannot give it at the pharmacy while you are breastfeeding. We check previous doses and cannot repeat a completed course. Anyone under 16 needs consent from a parent or legal guardian.',
        ),
        'page-templates/page-cholera.php' => array(
            'Cholera vaccination may be advised for some travellers at higher risk. Our pharmacist can assess your travel plans and advise whether it is suitable.' =>
                'Cholera vaccination may be advised for some travellers at higher risk. We are taking enquiries only. Please contact us for advice on your trip and where to get vaccinated.',
            'per dose (two-dose vaccine, £70 for 2 doses)' =>
                'per dose. This vaccine needs two doses from age 6 or three for children aged 2 to 5.',
            'Mixed with a little water and drunk on the spot — nothing to inject.' =>
                'The vaccine is mixed with water and taken as a drink.',
            'Two-dose vaccine: £35 per dose, so £70 for 2 doses; children aged 2 to 5 need three doses. Single-dose vaccine: £70. Our pharmacist will tell you the full price, including any further doses, before any vaccine is given.' =>
                'For the course at £35 per dose, people aged 6 and over need two doses (£70). Children aged 2 to 5 need three doses. The separate single dose vaccine costs £70. Our pharmacist will tell you the full price, including any further doses, before any vaccine is given.',
            'How the Appointment Works' =>
                'What to discuss with our pharmacist',
            'A quick visit to our Wythenshawe pharmacy — no fuss, no needles' =>
                'Ask us about your destination and travel dates.',
            'We give it privately, with no GP referral needed. You may also be able to get cholera vaccination free on the NHS after a risk assessment at your GP surgery.' =>
                'We are currently taking enquiries only. You may also be able to get cholera vaccination free on the NHS after a risk assessment at your GP surgery.',
        ),
        'page-templates/page-corporate.php' => array(
            'Workplace vaccination programmes for businesses across Wythenshawe and Greater Manchester. Tailored, flexible solutions for teams of any size — on-site at your workplace or here at our Wythenshawe clinic.' =>
                'Ask our Wythenshawe pharmacy about vaccination for your team. We check each person’s needs and confirm which services we can offer at your workplace after a premises assessment.',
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
            'Dengue spreads through mosquito bites in many tropical and subtropical areas, including Asia, Africa, the Caribbean, Central and South America and the Pacific Islands. The dengue vaccine is a live attenuated vaccine, given as 2 doses, 3 months apart. To have both doses before you travel, book your first dose at least 3 months before you go. If your trip is sooner, you may not be able to have both doses before you leave. Our pharmacist can talk this through with you.' =>
                'Dengue spreads through mosquito bites in many tropical and subtropical areas, including Asia, Africa, the Caribbean, Central and South America and the Pacific Islands. The dengue vaccine is a live attenuated vaccine, given as 2 doses, 3 months apart. Allow at least 3 months for both doses before travel. If your trip is sooner, you may not be able to have both doses before you leave. Our pharmacist can talk this through with you.',
            'The 2 doses are 3 months apart, so book early.' =>
                'The 2 doses are 3 months apart, so seek advice early.',
            'From first chat to final dose, at our Wythenshawe pharmacy' =>
                'What to discuss with our pharmacist',
            'We vaccinate children aged 4 and over and adults, if they have had dengue before and our pharmacist confirms the vaccine is suitable. Under 16s need a parent or guardian\'s consent. If you are over 60, our pharmacist will talk this through with you first, as there is no information yet on how the vaccine works in people over 60.' =>
                'Adults and children aged 4 or over may be eligible after assessment if their previous dengue infection can be verified. Under 16s need a parent or guardian\'s consent. If you are over 60, our pharmacist will talk this through with you first, as there is no information yet on how the vaccine works in people over 60.',
            'Dengue vaccination is not on the NHS list of free travel vaccinations, so for travel we offer it privately. You do not need a GP referral.' =>
                'Dengue vaccination is not on the NHS list of free travel vaccinations, and we are currently taking enquiries only.',
        ),
        'page-templates/page-dtp.php' => array(
            'Not sure when you last had a DTP booster? If it has been over 10 years and your trip takes you somewhere medical help may be hard to reach, or where TravelHealthPro advises polio or diphtheria protection, our Wythenshawe pharmacy can give a single combined diphtheria, tetanus and polio booster before you travel.' =>
                'Our private travel booster is for people aged 6 or over who have completed all five doses and had their last dose more than 10 years ago. We check for reports of wild polio or a need for tetanus protection on your route. We cannot give this booster during pregnancy. Anyone under 16 needs consent from a parent or guardian.',
            'Most people in the UK had diphtheria, tetanus and polio vaccines as children, with the last dose usually at around 13 or 14. One booster covers all three diseases. For travel, a booster may be recommended if your last dose was more than 10 years ago and you are going somewhere medical help may be hard to reach, or where polio or diphtheria is a risk.' =>
                'Most people in the UK had diphtheria, tetanus and polio vaccines as children, with the last dose usually at around 13 or 14. One booster covers all three diseases. For travel, a booster may be recommended if your last dose was more than 10 years ago and you are going somewhere medical help may be hard to reach, or where there are reports of wild polio.',
            'For travel, a booster may be recommended if your last dose was more than 10 years ago and you are going somewhere medical help may be hard to reach, or where TravelHealthPro advises polio or diphtheria protection. For most adults the last dose was at school. Talk it through with our pharmacist if you are unsure.' =>
                'For travel, a booster may be recommended if your last dose was more than 10 years ago and you are going somewhere medical help may be hard to reach, or where there are reports of wild polio. For most adults the last dose was at school. Talk it through with our pharmacist if you are unsure.',
            'Anywhere it may be difficult to get medical help quickly, such as remote or rural areas, and countries where TravelHealthPro advises polio or diphtheria protection. We also check whether your destination asks for proof of polio vaccination.' =>
                'Anywhere it may be difficult to get medical help quickly, such as remote or rural areas, and areas with reports of wild polio. We also check whether your destination asks for proof of polio vaccination.',
        ),
        'page-templates/page-hair-loss.php' => array(
            'Prescription-only treatment for men aged 18 and over, if suitable' =>
                'Assessment for male pattern hair loss from age 18',
            'Some hair loss treatments are prescription-only medicines. You do not need to bring a prescription: our pharmacist can supply a prescription-only treatment after a face-to-face consultation, for men aged 18 and over, and only if it is suitable for you. Other options can be bought from a pharmacy without a prescription, and we still recommend talking to our pharmacist first.' =>
                'Some hair loss treatments are prescription-only medicines. You do not need to bring a prescription. Men aged 18 and over can book a consultation for male pattern hair loss. Our pharmacist checks your age and suitability in person before deciding whether to supply treatment. Other options can be bought from a pharmacy without a prescription, and we still recommend talking to our pharmacist first.',
            'Tell your doctor promptly about any breast changes, such as lumps, pain, swelling or nipple discharge. Women who are pregnant or may become pregnant should not handle crushed or broken tablets. The tablet can lower the result of a PSA blood test, so tell your doctor you take it if you have this test.' =>
                'Tell your doctor promptly about any breast changes, such as lumps, pain, swelling or nipple discharge. If you are pregnant, do not handle the tablets. If you could become pregnant, do not handle crushed or broken tablets. The tablet can lower the result of a PSA blood test, so tell your doctor you take it if you have this test.',
        ),
        'page-templates/page-hepatitisa.php' => array(
            'Street food, local water, close contact with people — hepatitis A travels through all of them. Our Wythenshawe pharmacy runs the two-dose course for adults and children aged 1 and over, protecting you for up to 25 years.' =>
                'We assess adults and children from age 1 for hepatitis A vaccination in Wythenshawe. Please check with us before booking for a child aged 1. A full course of two doses can protect you for up to 25 years.',
            'Hepatitis A attacks the liver and spreads easily — through contaminated food or water, or just close contact with an infected person. It shows up more often across South Asia, Southeast Asia, Africa, and Central and South America. The jab goes into the upper arm: one dose to start, then a booster 6 to 12 months on that stretches your protection out to 25 years.' =>
                'Hepatitis A attacks the liver and spreads easily — through contaminated food or water, or just close contact with an infected person. It shows up more often across South Asia, Southeast Asia, Africa, and Central and South America. The jab usually goes into the upper arm: one dose to start, then a booster 6 to 12 months on that stretches your protection out to 25 years.',
            'Aged 1 and over, especially these two groups' =>
                'Assessment from age 1 for travellers at risk',
            'A quick jab in the upper arm — most people barely notice it.' =>
                'The injection is usually given in the upper arm. Young children may have it in the thigh.',
        ),
        'page-templates/page-hepatitisb.php' => array(
            'Beyond travel, this vaccine\'s often recommended for people facing medical or dental treatment abroad, healthcare and lab workers, and anyone whose personal circumstances put them at higher risk.' =>
                'Our private service is for people at risk through travel to areas of intermediate or high risk, or through work. We cannot give this vaccine during pregnancy or after a possible exposure. Seek urgent medical advice after possible exposure.',
            'Not just travellers — anyone with an increased personal risk too' =>
                'For people at risk through travel or work',
            'Given in the upper arm at your first appointment — no waiting around.' =>
                'If suitable, the first dose is usually given in the upper arm. Young children may have it in the thigh.',
            'Remaining doses get booked in so the full course lands before you fly.' =>
                'We plan your remaining doses, including any you need after you return.',
            'Travel hepatitis B vaccination sits outside the NHS, so book with us directly.' =>
                'If you may be eligible for NHS vaccination, ask your GP before booking privately.',
            'No — same three doses. Just pick "Child" on the booking calendar and we\'ll take it from there.' =>
                'Children must be at least 6 months old. Anyone under 16 needs consent from a parent or guardian. The standard course is 3 doses. An accelerated course needs 4 doses, including the last one at 12 months.',
            'Yes. The accelerated course is 4 doses: at 0, 1 and 2 months, with the fourth dose at 12 months completing the course. For adults, a very rapid course of 3 doses over 3 weeks (days 0, 7 and 21), with a fourth dose at 12 months, may be possible. Tell us your travel dates and the pharmacist will advise which course suits you.' =>
                'Yes. The accelerated course is 4 doses: at 0, 1 and 2 months, with the fourth dose at 12 months completing the course. For adults aged 18 or over, a very rapid course of 3 doses over 3 weeks (days 0, 7 and 21), with a fourth dose at 12 months, may be possible. Tell us your travel dates and the pharmacist will advise which course suits you.',
            'You\'ll only get partial cover. Try to get all three in — if time\'s tight before you travel, ask about the accelerated schedule instead.' =>
                'One or two doses may leave you at risk. Ask our pharmacist how to complete the course.',
        ),
        'page-templates/page-hpv.php' => array(
            'Pricing depends on age and the number of doses needed. Please contact us on 0161 998 7114 for current HPV vaccination pricing. Note: the NHS HPV vaccination programme covers eligible young people up to age 25 via school or GP. If you are over 25, or missed out and are no longer eligible on the NHS, our private service is available with no referral needed.' =>
                'Pricing depends on age and the number of doses needed. Please contact us on 0161 998 7114 for current HPV vaccination pricing. If you missed your school dose, ask your GP about free NHS vaccination before your 25th birthday. Other NHS routes are available for some adults. Our private service is for ages 9 to 45, after a suitability check.',
        ),
        'page-templates/page-japaneseencephalitis.php' => array(
            'Culex mosquitoes carry Japanese encephalitis around rural and farming areas of Asia, and severe cases can cause serious brain inflammation. The standard primary course is two doses 28 days apart. A shorter schedule may be suitable after assessment. Aim to finish both doses at least one week before possible exposure.' =>
                'Culex mosquitoes carry Japanese encephalitis around rural and farming areas of Asia, and severe cases can cause serious brain inflammation. The standard primary course is two doses 28 days apart. A shorter schedule may be suitable for adults aged 18 to 65 after assessment. Aim to finish both doses at least one week before possible exposure.',
            'Price is per dose. This is a private travel vaccination. Ask our pharmacist about course timing if you are travelling soon.' =>
                'Price is per dose. Our private service starts at age 1. Anyone under 16 needs consent from a parent or guardian. We cannot offer this vaccine during pregnancy or breastfeeding. Ask our pharmacist about timing if you are travelling soon.',
            'Given in the upper arm at your first appointment.' =>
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
            'Protect against measles, mumps and rubella with our private vaccination service in Wythenshawe, Manchester. One combined vaccine, given as a two-dose course, for children and for adults whose vaccination history is incomplete or uncertain. Children born on or after 1 January 2020 are now offered the MMRV vaccine (which also covers chickenpox) free on the NHS through their GP surgery, in place of MMR. If you or your child were born on or before 31 December 2019 and missed one or both MMR doses, you can also get them free on the NHS through your GP surgery.' =>
                'Protect against measles, mumps and rubella with our private vaccination service in Wythenshawe, Manchester. One combined vaccine, given as a two-dose course, for children and for adults whose vaccination history is incomplete or uncertain. For children born from 1 January 2020 who need to catch up, the NHS offers MMRV through their GP surgery. This also covers chickenpox. If you or your child were born on or before 31 December 2019 and missed one or both MMR doses, you can also get them free on the NHS through your GP surgery.',
            'If suitable, a single dose is £29, or £58 for the full two-dose course. For adults and children aged 18 months or over, the second dose is at least 4 weeks after the first. For children under 18 months, our pharmacist plans the second dose so the course counts as complete, usually at least 3 months later.' =>
                'If suitable, a single dose is £29, or £58 for the full two-dose course. For adults and children aged 18 months or over, the second dose is at least 4 weeks after the first. For a child under 18 months, speak to your GP about the NHS MMRV schedule. Please check with us before booking private MMR.',
        ),
        'page-templates/page-pneumonia.php' => array(
            'One jab, potentially years of protection. Our Wythenshawe pharmacy offers the pneumococcal vaccine privately — especially worth having from 65, with certain health conditions, or simply if you\'d rather not wait.' =>
                'We assess adults and children from age 2 for private pneumococcal vaccination in Wythenshawe. Our pharmacist checks your health and vaccination history. If you are 65 or over or have certain health conditions, ask your GP about free NHS vaccination first.',
            'dose needed' =>
                'dose for most adults',
            'This vaccine targets Streptococcus pneumoniae, a bacteria behind pneumonia and other serious infections. It\'s a single injection in the upper arm, and for most adults that\'s the whole story — though a second dose is sometimes advised for those at higher risk. Protection typically runs for years.' =>
                'Pneumococcal bacteria can cause pneumonia and other serious infections. Most adults need one injection. Your vaccination history and health conditions help us check which vaccine is suitable and whether you need another dose.',
            'Matters Most From 65' =>
                'NHS vaccination',
            'Worth having for adults 65+ and anyone with certain chronic conditions.' =>
                'People aged 65 and over and some people with health conditions can get vaccinated free on the NHS.',
            'Would rather not wait? We offer the pneumococcal vaccine privately here — no GP appointment, no referral, just book and come in.' =>
                'You do not need a GP referral for a private assessment. Please bring your vaccination record if you have it.',
            'Older adults and anyone managing a chronic condition' =>
                'The private service starts with an assessment from age 2. Being eligible for an assessment does not mean you need another dose.',
            'This is a private service — this vaccine is also available free on the NHS for some people, so it\'s worth asking your GP about that route first if it applies to you.' =>
                'Please tell us about any previous pneumococcal vaccines. We cannot vaccinate you privately during pregnancy, while breastfeeding, during chemotherapy or radiotherapy, or within three months of finishing either treatment.',
            'Suits Most Adults' =>
                'Who can be assessed?',
            'Especially relevant from 65 or with certain chronic conditions — we\'ll talk it through.' =>
                'We assess adults and children from age 2. Children under 16 need consent from a parent or legal guardian.',
            'Some people qualify depending on their circumstances — worth asking your GP practice about that route. Or book with us for a straightforward private appointment, no referral needed.' =>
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
            'Rabies is almost always fatal once symptoms show. Pre-exposure vaccination buys you time and simpler treatment if you\'re ever bitten. Most people have the standard three-dose course. If you are an adult aged 18 to 65 and there is not enough time for it before you fly (usually less than 3 weeks), an accelerated course gives the first 3 doses within one week.' =>
                'Our private rabies vaccination service is for people at risk before travel, from age 1. Anyone under 16 needs consent from a parent or guardian. We cannot vaccinate during pregnancy or breastfeeding. Ask us early so we can check the dates of your trip.',
            'It won\'t remove the need for care if you\'re bitten, but it buys you crucial time' =>
                'You still need urgent care after any bite or scratch',
            'Once symptoms appear, rabies is close to universally fatal. It attacks the nervous system and spreads through bites, scratches or saliva, with dogs responsible for up to 99% of human cases worldwide. The pre-exposure course is three doses. Standard: days 0, 7 and 28 (the third dose can be from day 21 if time is short). Accelerated: days 0, 3 and 7. A fourth dose at one year completes the accelerated course if you will keep travelling to high-risk areas, and is extra. The accelerated course is only for adults aged 18 to 65 who cannot fit in the standard course. Most travellers do not need routine boosters. Ask us about a single booster if your course was over a year ago and you are travelling to a high-risk area again. It won\'t remove the need for care if you\'re bitten, but it cuts down what treatment you\'ll need and buys time in places where that care is harder to reach.' =>
                'Once symptoms appear, rabies is close to universally fatal. It attacks the nervous system and spreads through bites, scratches or saliva, with dogs responsible for up to 99% of human cases worldwide. The pre-exposure course is three doses. Standard: days 0, 7 and 28 (the third dose can be on day 21 if time is short). Accelerated: days 0, 3 and 7. A fourth dose at one year completes the accelerated course if you will keep travelling to high-risk areas, and is extra. The accelerated course is only for adults aged 18 to 65 who cannot fit in the standard course. Most travellers do not need routine boosters. Ask us about a single booster if your course was over a year ago and you are travelling to a high-risk area again. Vaccination can simplify treatment. Seek urgent medical help immediately after any bite or scratch, even if vaccinated.',
            ': 3 doses on days 0, 7 and 28, with the third dose from day 21 if time is short (£70 per dose), so book around 4 weeks out.' =>
                ': 3 doses on days 0, 7 and 28, with the third dose on day 21 if time is short (£70 per dose). Please ask us to check your dates early.',
            'Both courses are 3 doses: £210 in total for the standard course (£70 per dose) or £255 for the accelerated course (£85 per dose). The accelerated course is only for adults aged 18 to 65. A fourth dose at one year completes the accelerated course if you will keep travelling to high-risk areas, and is extra. The travel health consultation is free. Our pharmacist will confirm which course is right for you at your first appointment.' =>
                'The first 3 doses cost £210 on the standard schedule (£70 per dose) or £255 on the accelerated schedule (£85 per dose). The accelerated course is only for adults aged 18 to 65. A fourth dose at one year completes the accelerated course if you will keep travelling to high-risk areas, and is extra. The travel health consultation is free. Our pharmacist will confirm which course is right for you at your first appointment.',
            '3 doses: days 0, 7 and 28 (third dose from day 21 if time is short)' =>
                '3 doses: days 0, 7 and 28 (third dose on day 21 if time is short)',
            'Prices are per dose. Both courses are 3 doses. The accelerated course also needs a 4th dose at one year if you keep travelling to high-risk areas. This isn\'t an NHS travel service. Our pharmacist will confirm which schedule suits you at your first visit.' =>
                'Prices are per dose. Both schedules start with 3 doses. The accelerated course also needs a 4th dose at one year if you keep travelling to high-risk areas. This isn\'t an NHS travel service. Our pharmacist will confirm which schedule suits you at your first visit.',
            'We confirm the course schedule fits comfortably before you fly.' =>
                'We check how much time you have before possible exposure. You may not be fully protected by the time you travel.',
            'Given in the upper arm at your first appointment.' =>
                'If suitable, the first dose is usually given in the upper arm. Young children may have it in the thigh.',
            'Children can have the standard course, which is worth considering given kids get bitten more often and mention it less.' =>
                'Our standard schedule can be considered for children aged 1 and over after assessment. Anyone under 16 needs consent from a parent or guardian.',
            'Ideally at least 4 weeks before you travel, to fit in all three doses of the standard course (days 0, 7 and 28, or day 21 for the third dose if time is short). Travelling in less than 3 weeks and aged 18 to 65? The accelerated course (days 0, 3 and 7) gives the first 3 doses within a week, so it\'s still worth calling us at short notice.' =>
                'Contact us as early as possible. The standard course is on days 0, 7 and 21 or 28. If you leave soon, call us before booking. We will check whether there is enough time before possible exposure, even with an accelerated schedule.',
            'Yes, for adults aged 18 to 65 who cannot fit in the standard course. We run an accelerated course of 3 doses on days 0, 3 and 7 at £85 per dose, plus a further dose at one year if you will keep travelling to high-risk areas. The standard course is days 0, 7 and 28 at £70 per dose. Tell us your travel dates and our pharmacist will confirm which one suits you.' =>
                'It may be possible for adults aged 18 to 65 who cannot fit in the standard course. Ask us to check your dates before booking. We run an accelerated course of 3 doses on days 0, 3 and 7 at £85 per dose, plus a further dose at one year if you will keep travelling to high-risk areas. The standard course is days 0, 7 and 28 at £70 per dose. Tell us your travel dates and our pharmacist will confirm which one suits you.',
        ),
        'page-templates/page-shingles.php' => array(
            'Protect yourself against shingles with our private vaccination service in Wythenshawe, Manchester. A two-dose vaccination course, recommended for adults from the age of 50, that reduces the risk of shingles and the painful nerve problems it can cause.' =>
                'Protect yourself against shingles with our private vaccination service in Wythenshawe, Manchester. Two doses help reduce the risk of shingles and lasting nerve pain. We offer vaccination from age 50 and to some younger adults after a suitability check.',
            'Price is £199 per dose, so the full two-dose course is £398. Both doses are required for maximum protection and are given 8 weeks to 6 months apart. No booster is currently recommended after completing the course. Please ask our team if you have any questions about suitability.' =>
                'Price is £199 per dose, so the full two-dose course is £398. We usually give the doses two months apart, or two to six months apart if needed. No booster is currently recommended after completing the course. Please ask our team if you have any questions about suitability.',
        ),
        'page-templates/page-tbe.php' => array(
            'TBE is a serious viral infection targeting the brain and nervous system, passed on through bites from infected Ixodes ticks across forested and rural Europe, Russia and parts of Asia. There\'s no specific antiviral for it, which is exactly why prevention matters. The standard course is 3 doses over 9 to 12 months, covering you for around 3 years — or there\'s an accelerated 2-dose option if your trip\'s sooner, with the third dose following later.' =>
                'TBE is a serious viral infection targeting the brain and nervous system, passed on through bites from infected Ixodes ticks across forested and rural Europe, Russia and parts of Asia. There\'s no specific antiviral for it, which is exactly why prevention matters. Both schedules need 3 doses. The second is usually given 1 to 3 months after the first, or 14 days later on the accelerated schedule. The third is due 5 to 12 months after the second.',
            '3 doses over 9–12 months, or an accelerated 2-dose option before travel with the third later.' =>
                'Both schedules need 3 doses. The accelerated schedule brings the second dose forward to day 14.',
            'Child: £50 per dose. Adult: £55 per dose. Standard course is 3 doses over 9–12 months; accelerated 2-dose option available before travel, third dose later. Not an NHS travel service.' =>
                'Child: £50 per dose. Adult: £55 per dose. Both schedules require 3 doses. The third is due 5 to 12 months after the second. Not an NHS travel service.',
            'Given in the upper arm at your first appointment.' =>
                'If suitable, the first dose is usually given in the upper arm. Young children may have it in the thigh.',
            'Standard is 3 doses spread over 9 to 12 months. Accelerated gets 2 doses in before you travel (day 0 and day 14), with the third following at 5 to 12 months — handy if time\'s tight.' =>
                'The second dose is given 1 to 3 months after the first on the standard schedule, or after 14 days on the accelerated schedule. Both need a third dose 5 to 12 months after the second. You may not be fully protected if you have not completed the course at least 14 days before exposure.',
            'Depends on where you\'re headed — kids travelling to the same forested or rural regions can be vaccinated too. Use the "Child" option on the calendar below.' =>
                'We can assess children from age 1 if their trip puts them at risk. Anyone under 16 needs consent from a parent or guardian. We cannot offer this vaccine during pregnancy or breastfeeding.',
            'Book your TBE vaccine with our Wythenshawe team — standard or accelerated, your call.' =>
                'Ask our Wythenshawe team which schedule fits your trip.',
        ),
        'page-templates/page-travel-brazil.php' => array(
            'Rio de Janeiro, Sao Paulo, and coastal cities are generally malaria-free.' =>
                'Malaria risk is very low in Rio de Janeiro and São Paulo and low in the Amazon basin. Avoid mosquito bites throughout your trip.',
            'Expert advice and vaccinations for your Brazil trip. Yellow Fever, Dengue, and more. Get protected with Wythenshawe\'s specialists.' =>
                'Planning a trip to Brazil? Ask our pharmacist about yellow fever, other travel vaccinations and avoiding mosquito bites.',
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
            'Meet with our pharmacist to discuss your itinerary and health history. We will administer necessary vaccinations and provide health advice.' =>
                'Our pharmacist will review your itinerary and health history and check which vaccines are suitable and available. We are taking enquiries only for cholera and dengue vaccination.',
            'From expert consultations to all vaccinations and official certificates' =>
                'Ask us about vaccinations, travel advice and certificates. We are taking enquiries only for cholera and dengue.',
            'Full range including yellow fever, rabies, and typhoid.' =>
                'Ask our pharmacist about yellow fever, rabies and typhoid vaccination.',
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
        'page-templates/page-travel-vietnam.php' => array(
            'Highland and forested areas, especially border regions, have higher malaria risk.' =>
                'In rural areas with low risk, avoid bites. Tablets may be considered in exceptional cases after specialist advice.',
            'Hanoi, Ho Chi Minh City, and popular coastal resorts have minimal risk.' =>
                'There is no malaria risk in Hanoi, Ho Chi Minh City, on the coast north of Nha Trang or on Phu Quoc Island.',
            'Malaria risk is low in major cities and coastal resorts but present in rural areas. Dengue fever is a risk nationwide.' =>
                'There is no malaria risk in the major cities. Some rural areas have a low risk. Dengue fever is a risk nationwide.',
        ),
        'page-templates/page-typhoid.php' => array(
            'Needle or no needle — your call. Our Wythenshawe pharmacy offers a single injection or a course of oral capsules, both giving around 3 years\' protection for travel to South Asia, Southeast Asia, Africa and beyond.' =>
                'Our pharmacist checks suitability for the injection from age 2 or capsules from age 5. Our Wythenshawe pharmacy offers a single injection or a course of oral capsules, both giving around 3 years\' protection for travel to South Asia, Southeast Asia, Africa and beyond.',
            'Same protection either way — the choice is entirely down to you' =>
                'Your age, medicines and health affect which option is suitable',
            'Choose Injection or Oral Capsules' =>
                'Injection or oral capsules',
            'Pick What Suits You' =>
                'How the two options work',
            'Same protection level — it really is just personal preference' =>
                'The injection is for ages 2 and over and the capsules for ages 5 and over. Anyone under 16 needs consent from a parent or guardian. We cannot give either vaccine during pregnancy.',
            'Protection-wise, they\'re about the same over 3 years, so it\'s really down to preference. Injection means one visit and you\'re done; capsules skip the needle but need three doses on alternate days.' =>
                'The injection is an option from age 2 and capsules from age 5. Our pharmacist checks your health, medicines and travel dates. If both are suitable, we can discuss your preference.',
            'Injection: at least 2 weeks out. Capsules: finished at least a week before you fly. Earlier is always better for immunity to fully develop.' =>
                'Injection: at least 2 weeks out. Capsules: finished at least a week before you fly. Neither option gives complete protection.',
            'Choose injection or capsules, then pick a time that suits you at our Bowland clinic' =>
                'Check which option is suitable, then pick a time that suits you at our Bowland clinic',
            'Book with our Wythenshawe team — injection or capsules, whichever you\'d rather.' =>
                'Ask our Wythenshawe team which option is suitable for you.',
        ),
        'page-templates/page-whoopingcough.php' => array(
            'We offer private whooping cough vaccination at our pharmacy in Wythenshawe. Speak to a pharmacist if you are unsure whether it is suitable for you.' =>
                'We offer private whooping cough vaccination at our pharmacy in Wythenshawe. Our private booster is for people aged 10 or over who need one and completed their primary course more than five years ago. Under 16s need consent from a parent or legal guardian. If you are pregnant, please see your NHS midwife or GP instead.',
            'Free on the NHS for pregnant women and the childhood schedule; otherwise book with us privately.' =>
                'The NHS offers this vaccine in pregnancy and as part of the childhood schedule. We only give private boosters after checking your vaccination history and suitability.',
        ),
        'page-templates/page-yellow-fever.php' => array(
            'Your yellow fever certificate becomes valid 10 days after vaccination. Please ensure you are vaccinated at least 10 days before entering a country that requires proof of vaccination.' =>
                'Your first yellow fever certificate becomes valid 10 days after vaccination. Please ensure you are vaccinated at least 10 days before entering a country that requires proof of vaccination.',
            'Your certificate becomes valid 10 days after vaccination. Book at least 10 days before travel.' =>
                'Your first certificate becomes valid 10 days after vaccination. Book at least 10 days before travel.',
            'Just one dose provides lifelong protection for most people. The certificate becomes valid 10 days after vaccination.' =>
                'Just one dose provides lifelong protection for most people. A first certificate becomes valid 10 days after vaccination.',
            'The vaccine is not suitable for infants under 6 months, people with severe egg allergies, those with weakened immune systems, or people with thymus disorders. The vaccine is usually given from 9 months of age. Some people, including anyone aged 60 or over, pregnant or breastfeeding, or with a weakened immune system, are at higher risk of serious side effects or may not be able to have it. The pharmacist will go through this with you. We can issue an exemption letter if needed.' =>
                'Our private service covers ages 9 months to 85 years after assessment. Anyone under 16 needs consent from a parent or guardian. From age 60, we only consider vaccination if your trip involves a significant, unavoidable risk of yellow fever transmission. A certificate requirement alone is not enough. We cannot vaccinate you if you are pregnant, breastfeeding a baby under 9 months or have had MMR in the past 28 days. If you are breastfeeding an older baby, please ask us for advice before booking. We also check your immune system, allergies including egg and chicken protein, and any problems with your thymus or surgery to remove it. Ask us about a medical exemption if you cannot be vaccinated.',
            'Book your yellow fever vaccination at our designated centre in Wythenshawe. We issue your certificate on the day. It becomes valid 10 days after your vaccination.' =>
                'Book your yellow fever vaccination at our designated centre in Wythenshawe. We issue your certificate on the day. Your first certificate becomes valid 10 days after vaccination.',
            'Bowland Pharmacy in Wythenshawe, south Manchester, is a designated yellow fever vaccination centre. Yellow fever vaccination costs £69, including your certificate, which we issue on the day. Your certificate becomes valid 10 days after your vaccination, so please book at least 10 days before you travel. Same-day appointments are available, subject to a pharmacist assessment. Book online below or call 0161 998 7114.' =>
                'Bowland Pharmacy in Wythenshawe, south Manchester, is a designated yellow fever vaccination centre. Yellow fever vaccination costs £69, including your certificate, which we issue on the day. Your first certificate becomes valid 10 days after vaccination, so please book at least 10 days before you travel. Same-day appointments are available, subject to a pharmacist assessment. Book online below or call 0161 998 7114.',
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
add_filter( 'acf/format_value', 'bp_service_copy', 5, 3 );
