<?php
/**
 * One-time seed on theme activation: pages, categories, UCs, sample updates
 * and demo complaints — data taken from the live tmcgulberg.com site.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function tmc_seed_all() {
	if ( get_option( 'tmc_seeded' ) ) {
		return;
	}
	update_option( 'tmc_seeded', 1 );

	// Permalinks: pretty URLs like the live site.
	global $wp_rewrite;
	$wp_rewrite->set_permalink_structure( '/%postname%/' );
	$wp_rewrite->flush_rules();

	// ---------- Pages ----------
	$pages = array(
		array( 'Home', 'home', '' ),
		array( 'Gulberg 360', 'gulberg360', 'template-gulberg360.php' ),
		array( 'Complaint', 'complaint', 'template-complaint.php' ),
		array( 'Complaint Centre', 'complaint-centre', 'template-complaint.php' ),
		array( 'Advance Search', 'advance-search', 'template-advance-search.php' ),
		array( 'Gallery', 'gallery', 'template-gallery.php' ),
		array( 'Federal B Area Block Map', 'federal-b-area-block-map', 'template-block-map.php' ),
	);

	$page_ids = array();
	foreach ( $pages as $p ) {
		$existing = get_page_by_path( $p[1] );
		if ( $existing ) {
			$page_ids[ $p[1] ] = (int) $existing->ID;
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => $p[0],
				'post_name'   => $p[1],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$page_ids[ $p[1] ] = (int) $id;
			if ( $p[2] ) {
				update_post_meta( $id, '_wp_page_template', $p[2] );
			}
		}
	}

	if ( ! empty( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
		update_option( 'page_for_posts', 0 );
	}

	// ---------- Departments ----------
	$departments = array(
		array( 'Roads', 'roads', 'سرکیں' ),
		array( 'Water & Sewerage', 'water-and-sewerage', 'پانی و سیوریج' ),
		array( 'Parks', 'parks', 'پارکس' ),
		array( 'Schools', 'schools', 'اسکول' ),
		array( 'Education', 'education', 'تعلِم' ),
		array( 'Health', 'health', 'صحت' ),
		array( 'Street Lights', 'mechanical-and-electrical', 'اسپرِّت لائطس' ),
		array( 'Climate', 'climate-actions', 'ماحولیات' ),
		array( 'Special Initiatives', 'special-initiatives', 'خصوصي اقدامات' ),
		array( 'Library', 'library', 'لائبریرِ' ),
		array( 'Meetings & Visits', 'meetings-visits', 'ملاقاتِ و دورّؤ' ),
		array( 'Mechanical & Electrical', 'mechanical-and-electrical-maintenance', 'مکینِکل و اليکپريکل' ),
	);

	$dept_id_by_slug = array();
	foreach ( $departments as $d ) {
		$term = get_term_by( 'slug', $d[1], 'category' );
		if ( ! $term ) {
			$term = wp_insert_term( $d[0], 'category', array( 'slug' => $d[1] ) );
			if ( is_wp_error( $term ) ) {
				continue;
			}
			$term_id = (int) $term['term_id'];
		} else {
			$term_id = (int) $term->term_id;
		}
		update_term_meta( $term_id, 'name_ur', $d[2] );
		wp_update_term( $term_id, 'category', array( 'description' => $d[2] ) );
		$dept_id_by_slug[ $d[1] ] = $term_id;
	}
	$dept_id_by_name = array();
	foreach ( $departments as $d ) {
		$dept_id_by_name[ $d[0] ] = $dept_id_by_slug[ $d[1] ];
	}

	// ---------- Union committees ----------
	$ucs = array(
		array( 1, 'Shafiq Colony', 'شفِق کالونِ', 'Asim Makhdomi', 'Sabir', 'uc-1-shafiq-colony' ),
		array( 2, 'Samanabad', 'سمن آباد', 'Faisal Sheikh', 'Zaheer Mustafa', 'uc-2-samanabad' ),
		array( 3, 'Waterpump', 'واپر پمپ', 'Mirza Afaq Baig', 'Noman ul Haq', 'uc-3-waterpump' ),
		array( 4, 'Naseerabad', 'نصِر آباد', 'Azeemullah Hussaini', 'Owais Baig', 'uc-4-naseerabad' ),
		array( 5, 'Yaseenabad', 'یاسِن آباد', 'Arif Munir', 'Mansoor Siddique', 'uc-5-yaseenabad' ),
		array( 6, 'Azizabad', 'عزِز آباد', 'Khwaja Qamar', 'Muhammad Ilyas', 'uc-6-azizabad' ),
		array( 7, 'Kareemabad · Hussainabad', 'کرِم آباد', 'Zubair Wali', 'Ilyas Memon', 'uc-7-kareemabad' ),
		array( 8, 'Gulberg · Ayesha Manzil', 'گلبرگ', 'Farooq Naimatullah', 'Shallal Ahmed', 'uc-8-gulberg' ),
	);

	$uc_id_by_no = array();
	foreach ( $ucs as $u ) {
		$term = get_term_by( 'slug', $u[5], 'category' );
		if ( ! $term ) {
			$term = wp_insert_term( $u[1], 'category', array( 'slug' => $u[5] ) );
			if ( is_wp_error( $term ) ) {
				continue;
			}
			$term_id = (int) $term['term_id'];
		} else {
			$term_id = (int) $term->term_id;
		}
		update_term_meta( $term_id, 'chairman', $u[3] );
		update_term_meta( $term_id, 'vice_chairman', $u[4] );
		update_term_meta( $term_id, 'name_ur', $u[2] );
		update_term_meta( $term_id, 'uc_no', $u[0] );
		wp_update_term( $term_id, 'category', array( 'description' => $u[2] ) );
		$uc_id_by_no[ $u[0] ] = $term_id;
	}

	// ---------- Sample updates ----------
	$rows = [
['Roads', '2026-12-03', 9, [6], 10,
                'بلاک 9: طیبہ مسجد سے یاسین آباد کمرشل تک روڈ کارپیٹنگ مکمل',
                'Road Carpeting from Taiba Masjid to Yaseenabad Commercial, Block 9',
                'A long-damaged road in Block 9 has been carpeted from Taiba Masjid to Yaseenabad Commercial.',
                'فیڈرل بی ایریا بلاک 9 میں شمیم اسکائی لائن، طیبہ مسجد سے مون جنرل اسٹور اور یاسین آباد کمرشل تک روڈ کارپیٹنگ کی گئی ہے۔'],
            ['Education', '2026-12-02', null, [], 1,
                'ڈاکٹر اے کیو خان ٹیک اسپیس: طلبہ اپنے سیکھنے کا تجربہ بیان کرتے ہیں',
                'Students Share Their Experience of A.Q. Khan Tech Space Sessions',
                'Government school students describe what they learned on the computers at the A.Q. Khan Tech Space.',
                'ڈاکٹر اے کیو خان ٹیک اسپیس میں سرکاری اسکول کے طلبہ نے کمپیوٹر اور ڈیجیٹل مہارت کے تجربات شیئر کیے۔'],
            ['Education', '2026-12-01', null, [], 3,
                'بیٹھک اسکول نیٹ ورک کی انتظامیہ کی ٹاؤن چیئرمین سے ملاقات',
                'Baithak School Network Management Meets the Town Chairman',
                'The Baithak School Network team called on the Town Chairman to discuss community schools.',
                'بیٹھک اسکول نیٹ ورک کی انتظامیہ کی ٹاؤن چیئرمین سے ملاقات ہوئی اور کمیونٹی اسکولوں پر تبادلہ خیال کیا گیا۔'],
            ['Water & Sewerage', '2026-11-30', 2, [7], 4,
                'بلاک 2: کراچی اکیڈمی اور دہلی کالج کے اطراف نالوں پر سلیب ڈالے جائیں گے',
                'Drain Slabs to Be Laid Around Karachi Academy and Delhi College, Block 2',
                'Concrete slabs will be placed over open drains near Karachi Academy and Delhi College.',
                'کراچی اکیڈمی اور دہلی کالج کے قریب نالوں پر سلیب ڈالنے کا کام شروع کیا جائے گا۔'],
            ['Street Lights', '2026-11-29', 17, [2], 3,
                'بلاک 17 کے پردہ پارک میں نئی لائٹس کی تنصیب مکمل',
                'New Lights Installed at Parda Park, Block 17',
                'New pole lights have been installed at Parda Park in Block 17.',
                'پردہ پارک بلاک 17 میں نئی لائٹس کی تنصیب مکمل کر لی گئی ہے۔'],
            ['Meetings & Visits', '2026-11-29', null, [], 1,
                'ٹاؤن چیئرمین کا نئے اسسٹنٹ کمشنر گلبرگ عمر اقبال کا خیر مقدم',
                'Town Chairman Welcomes New Assistant Commissioner Gulberg Umer Iqbal',
                'The Town Chairman welcomed the newly posted Assistant Commissioner Gulberg.',
                'ٹاؤن چیئرمین نے نئے اسسٹنٹ کمشنر گلبرگ عمر اقبال کا خیر مقدم کیا۔'],
            ['Roads', '2026-11-28', 17, [2], 1,
                'بلاک 17 کی تمام اہم شاہراہوں کی کارپیٹنگ مکمل',
                'All Main Roads in Block 17 Carpeted',
                'Carpeting of every main road in Block 17 has been completed.',
                'بلاک 17 کی تمام اہم شاہراہوں کی کارپیٹنگ مکمل ہو چکی ہے۔'],
            ['Street Lights', '2026-11-27', 14, [4], 1,
                'بلاک 14 کے فاطمہ پارک میں دہائیوں بعد روشنیاں بحال',
                'Lights Restored at Fatima Park, Block 14, After Decades',
                'Lighting at Fatima Park has been restored after many years of darkness.',
                'فاطمہ پارک بلاک 14 میں دہائیوں بعد روشنیاں بحال کر دی گئیں۔'],
            ['Special Initiatives', '2026-11-26', null, [], 5,
                'کراچی مارشل آرٹس سینٹر میں کھلاڑیوں کو بیلٹس اور میڈلز',
                'Belts and Medals Awarded to Athletes at Karachi Martial Arts Centre',
                'Athletes received belts and medals at the Karachi Martial Arts Centre.',
                'کراچی مارشل آرٹس سینٹر میں کھلاڑیوں کو بیلٹس اور میڈلز پیش کیے گئے۔'],
            ['Parks', '2026-11-26', 15, [3, 5, 6], 4,
                'بلاک 15: جمال منزل کے محلے میں عوامی کچہری',
                'Awami Kachehri Held in Jamal Manzil Neighbourhood, Block 15',
                'An open public hearing was held in Jamal Manzil to hear residents’ problems.',
                'جمال منزل کے محلے میں عوامی کچہری منعقد کی گئی اور عوام کے مسائل سنے گئے۔'],
            ['Roads', '2026-11-25', 10, [8], 5,
                'بلاک 10: سالوں بعد طویل سڑک کی کارپیٹنگ مکمل',
                'Long Block 10 Road Carpeted After Many Years',
                'A long stretch of road in Block 10 has been carpeted after years of neglect.',
                'بلاک 10 میں سالوں بعد طویل سڑک کی کارپیٹنگ مکمل کر لی گئی ہے۔'],
            ['Water & Sewerage', '2026-11-25', 3, [7], 1,
                'پوربندر کالونی بلاک 3 میں سیوریج کا مسئلہ حل',
                'Sewerage Problem Resolved in Porbandar Colony, Block 3',
                'The long-standing sewerage issue in Porbandar Colony has been fixed.',
                'پوربندر کالونی بلاک 3 میں سیوریج کا پرانا مسئلہ حل کر دیا گیا ہے۔'],
            ['Roads', '2026-11-24', 18, [2], 5,
                'بلاک 18: مظہر کلینک سے سمن آباد مسجد تک پیور بلاک کا کام',
                'Paver Blocks From Mazhar Clinic to Samanabad Masjid',
                'Paver block work is under way from Mazhar Clinic to Samanabad Masjid.',
                'مظہر کلینک سے سمن آباد مسجد تک پیور بلاکس لگائے جا رہے ہیں۔'],
            ['Health', '2026-11-22', 18, [2], 1,
                'سمن آباد بلاک 18: ایک بلاک، مکمل فلاحی ریاست',
                'Samanabad Block 18: One Block, a Complete Welfare State',
                'Samanabad now has a park, a health unit and restored schools in one block.',
                'سمن آباد بلاک 18 میں پارک، ہیلتھ یونٹ اور بحال شدہ اسکول ایک ساتھ موجود ہیں۔'],
            ['Special Initiatives', '2026-11-19', null, [], 3,
                'گلبرگ ٹاؤن کا انڈور بیڈمنٹن کورٹ تیار، افتتاح بہت جلد',
                'Gulberg Town’s Indoor Badminton Court Ready, Opening Soon',
                'The indoor badminton court at Gulberg Town is complete and will open shortly.',
                'گلبرگ ٹاؤن کا انڈور بیڈمنٹن کورٹ تیار ہے اور اس کا افتتاح بہت جلد ہوگا۔'],
];

	foreach ( $rows as $row ) {
		list( $categoryName, $date, $block, $ucNos, $photoCount, $titleUr, $titleEn, $excerptEn, $excerptUr ) = $row;

		if ( ! post_type_exists( 'post' ) ) {
			break;
		}

		// Skip duplicates on re-run.
		$existing = get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => 'any',
				'title'          => $titleEn,
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( $existing ) {
			continue;
		}

		$cat_ids = array();
		if ( isset( $dept_id_by_name[ $categoryName ] ) ) {
			$cat_ids[] = $dept_id_by_name[ $categoryName ];
		}
		foreach ( (array) $ucNos as $no ) {
			if ( isset( $uc_id_by_no[ (int) $no ] ) ) {
				$cat_ids[] = $uc_id_by_no[ (int) $no ];
			}
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_title'   => $titleEn,
				'post_content' => $excerptEn,
				'post_excerpt' => $excerptEn,
				'post_date'    => $date . ' 12:00:00',
				'post_category' => $cat_ids,
			)
		);
		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		update_post_meta( $post_id, '_tmc_title_ur', $titleUr );
		update_post_meta( $post_id, '_tmc_excerpt_ur', $excerptUr );
		update_post_meta( $post_id, '_tmc_body_ur', $excerptUr );
		if ( $block ) {
			update_post_meta( $post_id, '_tmc_block', (int) $block );
		}
		update_post_meta( $post_id, '_tmc_photo_count', (int) $photoCount );
	}

	// ---------- Demo complaints ----------
	$complaints = array(
		array(
			'ticket'    => 'TMC-26-00001',
			'name'      => 'Ahmed Raza',
			'mobile'    => '03001234567',
			'problem'   => 'Street lights',
			'block'     => 9,
			'uc'        => 6,
			'address'   => 'Yaseenabad Commercial, Block 9',
			'desc'      => 'Street lights on the main commercial road have been out for two weeks.',
			'status'    => 'tmc_new',
			'notes'     => '',
			'date'      => '2026-12-04 10:00:00',
		),
		array(
			'ticket'    => 'TMC-26-00002',
			'name'      => 'Sana Bibi',
			'mobile'    => '03219876543',
			'problem'   => 'Sewerage & drains',
			'block'     => 3,
			'uc'        => 7,
			'address'   => 'Porbandar Colony, Block 3',
			'desc'      => 'Drain water is overflowing in front of the house after every supply cycle.',
			'status'    => 'tmc_in_progress',
			'notes'     => 'Escalated to the water & sewerage section on 4 Dec 2026.',
			'date'      => '2026-12-03 09:00:00',
		),
	);

	foreach ( $complaints as $c ) {
		$existing = get_posts(
			array(
				'post_type'      => 'complaint',
				'post_status'    => 'any',
				'title'          => $c['ticket'],
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( $existing ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'complaint',
				'post_status'  => $c['status'],
				'post_title'   => $c['ticket'],
				'post_content' => $c['desc'],
				'post_date'    => $c['date'],
			)
		);
		if ( is_wp_error( $id ) || ! $id ) {
			continue;
		}
		update_post_meta( $id, '_name', $c['name'] );
		update_post_meta( $id, '_mobile', $c['mobile'] );
		update_post_meta( $id, '_problem_type', $c['problem'] );
		update_post_meta( $id, '_block', $c['block'] );
		update_post_meta( $id, '_uc', $c['uc'] );
		update_post_meta( $id, '_address', $c['address'] );
		if ( $c['notes'] ) {
			update_post_meta( $id, '_admin_notes', $c['notes'] );
		}
	}

	// Final flush after everything is in place.
	$wp_rewrite->flush_rules();
}
add_action( 'after_switch_theme', 'tmc_seed_all' );
