<?php get_header(); ?>

    <!-- Main Content -->
    <main id="main-content" tabindex="-1">
        <!-- Hero Section -->
        <section class="hero">
            <!-- Hero Background Elements -->
            <div class="hero__bg-elements">
                <div class="hero__orchid hero__orchid--1"></div>
                <div class="hero__orchid hero__orchid--2"></div>
                <div class="hero__light hero__light--1"></div>
                <div class="hero__light hero__light--2"></div>
            </div>
            
            <div class="hero__content">
                <div class="hero__main">
                    <div class="hero__tagline">
                        <span class="hero__tagline-text">心を大切に</span>
                    </div>
                    
                    <h1 class="hero__title">
                        <span class="hero__title-main">ご葬儀から</span>
                        <span class="hero__title-accent">ご創儀へ</span>
                    </h1>
                    
                    <p class="hero__subtitle">
                        故人様とご家族の想いを大切にし、<br class="hero__br-mobile">
                        心に残る温かいお別れのお手伝いをいたします
                    </p>
                    
                    <div class="hero__features">
                        <div class="hero__feature">
                            <i class="fas fa-clock" aria-hidden="true"></i>
                            <span>24時間365日<br>受付対応</span>
                        </div>
                        <div class="hero__feature">
                            <i class="fas fa-phone-alt" aria-hidden="true"></i>
                            <span>即日対応<br>可能</span>
                        </div>
                        <div class="hero__feature">
                            <i class="fas fa-heart" aria-hidden="true"></i>
                            <span>地域密着<br>真心の対応</span>
                        </div>
                        <div class="hero__feature">
                            <i class="fas fa-yen-sign" aria-hidden="true"></i>
                            <span>明朗会計<br>安心のご提案</span>
                        </div>
                    </div>
                </div>
                
                <div class="hero__actions">
                    <div class="hero__actions-top">
                        <div class="hero__emergency">
                            <div class="hero__emergency-label">
                                <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
                                <span>緊急の場合は今すぐお電話ください</span>
                            </div>
                            <a href="tel:0120-077-508" class="hero__phone-primary">
                                <div class="hero__phone-icon">
                                    <i class="fas fa-phone" aria-hidden="true"></i>
                                    <div class="hero__phone-pulse"></div>
                                </div>
                                <div class="hero__phone-content">
                                    <span class="hero__phone-label">フリーダイヤル</span>
                                    <span class="hero__phone-number">0120-077-508</span>
                                    <span class="hero__phone-note">24時間受付・相談無料</span>
                                </div>
                            </a>
                        </div>
                        <div class="hero__cta-group">
                            <a href="#plans" class="btn btn--primary btn--sm hero__cta-btn">
                                <i class="fas fa-list-alt" aria-hidden="true"></i>
                                <span>プラン・料金を見る</span>
                            </a>
                            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--secondary btn--sm hero__cta-btn">
                                <i class="fas fa-file-alt" aria-hidden="true"></i>
                                <span>無料資料請求</span>
                            </a>
                        </div>
                    </div>

                    <div class="hero__banners">
                        <a href="https://www.zensoren.or.jp/" target="_blank" rel="noopener noreferrer" class="hero__banner-link">
                            <img src="<?php echo esc_url(get_theme_file_uri('images/zensouren.gif')); ?>" alt="全日本葬祭業協同組合連合会" loading="lazy">
                        </a>
                        <a href="https://www.olive-ins.co.jp/" target="_blank" rel="noopener noreferrer" class="hero__banner-link">
                            <img src="<?php echo esc_url(get_theme_file_uri('images/olive.png')); ?>" alt="オリーブ少額短期保険" loading="lazy">
                        </a>
                        <div class="hero__ambassador">
                            <img src="<?php echo esc_url(get_theme_file_uri('images/ambassador3_compressed.jpg')); ?>" alt="全葬連フューネラルアンバサダー 田村 淳" loading="lazy">
                            <span class="hero__ambassador-caption">全葬連フューネラルアンバサダー 田村 淳</span>
                        </div>
                    </div>

                    <div class="hero__quick-info">
                        <div class="hero__location">
                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                            <span>長野県飯田市・南信地域対応</span>
                        </div>
                        <div class="hero__parking">
                            <i class="fas fa-car" aria-hidden="true"></i>
                            <span>大駐車場完備（200台収容）</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 企業理念セクション -->
            <div class="hero__philosophy">
                <div class="hero__philosophy-content">
                    <h2 class="hero__philosophy-title">「こころ」を大切にする企業理念</h2>
                    <p class="hero__philosophy-text">
                        私たちは、ご家族の「こころ」に寄り添い、故人様への深い愛と感謝の気持ちを
                        形にするお手伝いをいたします。お葬式は単なる儀式ではなく、
                        新たな物語の始まり「創儀」として、心に残る温かなひとときをお創りします。
                    </p>
                    <div class="hero__philosophy-features">
                        <div class="hero__philosophy-item">
                            <div class="hero__philosophy-icon">
                                <i class="fas fa-praying-hands" aria-hidden="true"></i>
                            </div>
                            <div class="hero__philosophy-content-item">
                                <h3>真心込めたサービス</h3>
                                <p>ご家族の気持ちを第一に考え、心を込めてお手伝いします</p>
                            </div>
                        </div>
                        <div class="hero__philosophy-item">
                            <div class="hero__philosophy-icon">
                                <i class="fas fa-users" aria-hidden="true"></i>
                            </div>
                            <div class="hero__philosophy-content-item">
                                <h3>地域に根ざした信頼</h3>
                                <p>地域の皆様に支えられ信頼を築いてまいりました</p>
                            </div>
                        </div>
                        <div class="hero__philosophy-item">
                            <div class="hero__philosophy-icon">
                                <i class="fas fa-seedling" aria-hidden="true"></i>
                            </div>
                            <div class="hero__philosophy-content-item">
                                <h3>新たな始まりへ</h3>
                                <p>お別れから新しい歩みへ、希望を込めてサポートします</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- お知らせ・新着情報 -->
        <!-- <section class="news-section">
            <div class="container">
                <div class="news-section__header">
                    <h2 class="news-section__title">
                        <i class="fas fa-bullhorn" aria-hidden="true"></i>
                        お知らせ・新着情報
                    </h2>
                    <a href="#news" class="news-section__more">一覧を見る</a>
                </div>
                <div class="news-list">
                    <article class="news-item">
                        <time class="news-item__date" datetime="2024-01-15">2024.01.15</time>
                        <span class="news-item__category news-item__category--important">重要</span>
                        <h3 class="news-item__title">
                            <a href="#news1">年末年始の営業時間について</a>
                        </h3>
                    </article>
                    <article class="news-item">
                        <time class="news-item__date" datetime="2024-01-10">2024.01.10</time>
                        <span class="news-item__category">お知らせ</span>
                        <h3 class="news-item__title">
                            <a href="#news2">新しい家族葬プランのご案内</a>
                        </h3>
                    </article>
                    <article class="news-item">
                        <time class="news-item__date" datetime="2024-01-05">2024.01.05</time>
                        <span class="news-item__category">イベント</span>
                        <h3 class="news-item__title">
                            <a href="#news3">終活セミナー開催のお知らせ</a>
                        </h3>
                    </article>
                </div>
            </div>
        </section> -->

        <!-- Funeral Plans Section -->
        <section class="plans" id="plans" aria-labelledby="plans-title">
            <div class="container">
                <header class="section-header">
                    <h2 class="section-title" id="plans-title">
                        <span class="section-title__main">葬儀プラン</span>
                        <span class="section-title__sub">Funeral Plans</span>
                    </h2>
                    <p class="section-description">
                        ご予算やご希望に合わせて、様々な葬儀プランをご用意しております。<br>
                        すべてのプランで心のこもったお見送りをサポートいたします。
                    </p>
                </header>

                <div class="plans__grid">

                    <!-- 一般葬プラン -->
                    <div class="plans__general-section">
                        <p class="plans__general-subtitle">故人様に相応しい、心のこもったお見送りをお選びください</p>
                        <div class="plans__general-grid">
                            
                            <!-- 雪月花プラン -->
                            <article class="plan-card" data-plan="setugekka">
                                <div class="plan-card__image">
                                    <img src="<?php echo esc_url( get_theme_file_uri( 'images/plans/setugekka.webp' ) ); ?>" alt="雪月花プランの祭壇" width="1200" height="503" loading="lazy" decoding="async">
                                </div>
                                <div class="plan-card__category">一般葬</div>
                                <div class="plan-card__header">
                                    <h4 class="plan-card__title">雪月花</h4>
                                    
                                    <!-- プラン内容 -->
                                    <div class="plan-card__features-icons">
                                        <div class="plan-feature-item">
                                            <div class="plan-feature-icon">
                                                <i class="fas fa-praying-hands" aria-hidden="true"></i>
                                            </div>
                                            <span class="plan-feature-text">お迎え</span>
                                        </div>
                                        <div class="plan-feature-item">
                                            <div class="plan-feature-icon">
                                                <i class="fas fa-home" aria-hidden="true"></i>
                                            </div>
                                            <span class="plan-feature-text">ご安置</span>
                                        </div>
                                        <div class="plan-feature-item">
                                            <div class="plan-feature-icon">
                                                <i class="fas fa-hands-praying" aria-hidden="true"></i>
                                            </div>
                                            <span class="plan-feature-text">お通夜</span>
                                        </div>
                                        <div class="plan-feature-item">
                                            <div class="plan-feature-icon">
                                                <i class="fas fa-seedling" aria-hidden="true"></i>
                                            </div>
                                            <span class="plan-feature-text">火葬</span>
                                        </div>
                                        <div class="plan-feature-item">
                                            <div class="plan-feature-icon">
                                                <i class="fas fa-heart" aria-hidden="true"></i>
                                            </div>
                                            <span class="plan-feature-text">告別式</span>
                                        </div>
                                        <div class="plan-feature-item">
                                            <div class="plan-feature-icon">
                                                <i class="fas fa-praying-hands" aria-hidden="true"></i>
                                            </div>
                                            <span class="plan-feature-text">葬儀</span>
                                        </div>
                                    </div>
                                    
                                    <div class="plan-card__price">
                                        <div class="plan-card__price-member">
                                            <span class="plan-card__price-label">会員価格</span>
                                            <div class="plan-card__price-details">
                                                <div class="plan-card__price-main">
                                                    <span class="plan-card__amount">705,000</span>
                                                    <span class="plan-card__unit">円（税抜）～</span>
                                                </div>
                                                <div class="plan-card__price-tax">
                                                    <span class="plan-card__amount-tax">775,500</span>
                                                    <span class="plan-card__unit-tax">円（税込）～</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="plan-card__price-regular">
                                            <span class="plan-card__price-label">一般価格</span>
                                            <div class="plan-card__price-details">
                                                <div class="plan-card__price-main">
                                                    <span class="plan-card__amount">800,000</span>
                                                    <span class="plan-card__unit">円（税抜）～</span>
                                                </div>
                                                <div class="plan-card__price-tax">
                                                    <span class="plan-card__amount-tax">880,000</span>
                                                    <span class="plan-card__unit-tax">円（税込）～</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- 詳しく見るボタン -->
                                    <div class="plan-card__cta">
                                        <a href="<?php echo esc_url(home_url('/ippansou/')); ?>" class="btn btn--hero plan-card__details-btn">
                                            <i class="fas fa-search" aria-hidden="true"></i>
                                            詳しく見る
                                            <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>

                            <!-- 家族葬プラン -->
                            <article class="plan-card" data-plan="hikari">
                                <div class="plan-card__image">
                                    <img src="<?php echo esc_url( get_theme_file_uri( 'images/plans/hikari.webp' ) ); ?>" alt="光プランの祭壇" width="1200" height="577" loading="lazy" decoding="async">
                                </div>
                                <div class="plan-card__category">家族葬</div>
                                <div class="plan-card__header">
                                    <h4 class="plan-card__title">光プラン</h4>
                                    
                                    <!-- プラン内容 -->
                                    <div class="plan-card__features-icons">
                                        <div class="plan-feature-item">
                                            <div class="plan-feature-icon">
                                                <i class="fas fa-praying-hands" aria-hidden="true"></i>
                                            </div>
                                            <span class="plan-feature-text">お迎え</span>
                                        </div>
                                        <div class="plan-feature-item">
                                            <div class="plan-feature-icon">
                                                <i class="fas fa-home" aria-hidden="true"></i>
                                            </div>
                                            <span class="plan-feature-text">ご安置</span>
                                        </div>
                                        <!-- <div class="plan-feature-item">
                                            <div class="plan-feature-icon">
                                                <i class="fas fa-hands-praying" aria-hidden="true"></i>
                                            </div>
                                            <span class="plan-feature-text">お通夜</span>
                                        </div> -->
                                        <div class="plan-feature-item">
                                            <div class="plan-feature-icon">
                                                <i class="fas fa-seedling" aria-hidden="true"></i>
                                            </div>
                                            <span class="plan-feature-text">火葬</span>
                                        </div>
                                        <div class="plan-feature-item">
                                            <div class="plan-feature-icon">
                                                <i class="fas fa-praying-hands" aria-hidden="true"></i>
                                            </div>
                                            <span class="plan-feature-text">葬儀</span>
                                        </div>
                                    </div>
                                    
                                    <div class="plan-card__price">
                                        <div class="plan-card__price-member">
                                            <span class="plan-card__price-label">会員価格</span>
                                            <div class="plan-card__price-details">
                                                <div class="plan-card__price-main">
                                                    <span class="plan-card__amount">425,000</span>
                                                    <span class="plan-card__unit">円（税抜）～</span>
                                                </div>
                                                <div class="plan-card__price-tax">
                                                    <span class="plan-card__amount-tax">467,500</span>
                                                    <span class="plan-card__unit-tax">円（税込）～</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="plan-card__price-regular">
                                            <span class="plan-card__price-label">一般価格</span>
                                            <div class="plan-card__price-details">
                                                <div class="plan-card__price-main">
                                                    <span class="plan-card__amount">500,000</span>
                                                    <span class="plan-card__unit">円（税抜）～</span>
                                                </div>
                                                <div class="plan-card__price-tax">
                                                    <span class="plan-card__amount-tax">550,000</span>
                                                    <span class="plan-card__unit-tax">円（税込）～</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- 詳しく見るボタン -->
                                    <div class="plan-card__cta">
                                        <a href="<?php echo esc_url(home_url('/family/')); ?>" class="btn btn--hero plan-card__details-btn">
                                            <i class="fas fa-search" aria-hidden="true"></i>
                                            詳しく見る
                                            <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>

                            <!-- 火葬プラン -->
                            <article class="plan-card" data-plan="kasou">
                                <!-- 火葬プランは祭壇写真がないため、画像枠の代わりに文字パネルで高さを揃える -->
                                <div class="plan-card__image plan-card__image--text">
                                    <p class="plan-card__image-catch">ご火葬のみの、<br>心静かなお見送り</p>
                                </div>
                                <div class="plan-card__category">火葬</div>
                                <div class="plan-card__header">
                                    <h4 class="plan-card__title">火葬プラン</h4>
                                    
                                    <!-- プラン内容 -->
                                    <div class="plan-card__features-icons">
                                        <div class="plan-feature-item">
                                            <div class="plan-feature-icon">
                                                <i class="fas fa-heart" aria-hidden="true"></i>
                                            </div>
                                            <span class="plan-feature-text">ご逝去</span>
                                        </div>
                                        <div class="plan-feature-item">
                                            <div class="plan-feature-icon">
                                                <i class="fas fa-home" aria-hidden="true"></i>
                                            </div>
                                            <span class="plan-feature-text">お迎え・安置</span>
                                        </div>
                                        <div class="plan-feature-item">
                                            <div class="plan-feature-icon">
                                                <i class="fas fa-comments" aria-hidden="true"></i>
                                            </div>
                                            <span class="plan-feature-text">お打ち合わせ</span>
                                        </div>
                                        <div class="plan-feature-item">
                                            <div class="plan-feature-icon">
                                                <i class="fas fa-seedling" aria-hidden="true"></i>
                                            </div>
                                            <span class="plan-feature-text">納棺・出棺・荼毘</span>
                                        </div>
                                    </div>
                                    
                                    <div class="plan-card__price">
                                        <div class="plan-card__price-member">
                                            <span class="plan-card__price-label">会員価格</span>
                                            <div class="plan-card__price-details">
                                                <div class="plan-card__price-main">
                                                    <span class="plan-card__amount">200,000</span>
                                                    <span class="plan-card__unit">円（税抜）～</span>
                                                </div>
                                                <div class="plan-card__price-tax">
                                                    <span class="plan-card__amount-tax">220,000</span>
                                                    <span class="plan-card__unit-tax">円（税込）～</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="plan-card__price-regular">
                                            <span class="plan-card__price-label">一般価格</span>
                                            <div class="plan-card__price-details">
                                                <div class="plan-card__price-main">
                                                    <span class="plan-card__amount">250,000</span>
                                                    <span class="plan-card__unit">円（税抜）～</span>
                                                </div>
                                                <div class="plan-card__price-tax">
                                                    <span class="plan-card__amount-tax">275,000</span>
                                                    <span class="plan-card__unit-tax">円（税込）～</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- 電話でご相談くださいボタン -->
                                    <div class="plan-card__cta">
                                        <a href="#contact" class="btn btn--hero plan-card__details-btn">
                                            <i class="fas fa-phone" aria-hidden="true"></i>
                                            電話でご相談ください
                                            <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>


                        </div>
                        
                    </div>


                </div>

                <div class="plans__footer">
                    <p class="plans__note">
                        ※ 表示価格は基本プランの目安です。詳細な料金はお見積りにてご案内いたします。<br>
                        ※ オプションサービスも豊富にご用意しております。お気軽にご相談ください。
                    </p>
                    <div class="plans__cta">
                        <a href="#contact" class="btn btn--primary btn--large">
                            <i class="fas fa-phone" aria-hidden="true"></i>
                            まずはお気軽にご相談ください
                        </a>
                        <!-- <a href="#comparison" class="btn btn--secondary btn--large">
                            <i class="fas fa-balance-scale" aria-hidden="true"></i>
                            プラン比較表を見る
                        </a> -->
                    </div>
                </div>
            </div>
        </section>

        <!-- Facilities Section -->
        <section class="facilities" id="facilities" aria-labelledby="facilities-title">
            <div class="container">
                <header class="section-header">
                    <h2 class="section-title" id="facilities-title">
                        <span class="section-title__main">式場・施設案内</span>
                        <span class="section-title__sub">Facilities</span>
                    </h2>
                    <p class="section-description">
                        故人様とご家族の想いに寄り添う、3つのホールと充実した設備。<br>
                        大切な方との最後のお別れを、心安らぐ空間でお迎えください。
                    </p>
                </header>

                <!-- Halls Section -->
                <div class="facilities__halls">
                    <!-- Main Hall -->
                    <article class="hall-card hall-card--main" data-hall="main">
                        <!-- TODO: 画像が用意でき次第、以下のコメントを解除してプレースホルダーを削除 -->
                        <div class="hall-card__gallery hall-card__gallery--placeholder">
                            <i class="fas fa-image" aria-hidden="true"></i>
                            <span>画像準備中</span>
                        </div>
                        <!-- 画像用意後に復元するギャラリー
                        <div class="hall-card__gallery">
                            <div class="hall-card__main-image">
                                <img src="<?php echo esc_url(get_theme_file_uri('images/facilities/main-hall/main.jpg')); ?>"
                                     alt="メインホール（1F・500名収容）"
                                     loading="lazy"
                                     decoding="async"
                                     width="800"
                                     height="500">
                            </div>
                            <div class="hall-card__thumbnails">
                                <button class="hall-card__thumb active" data-image="main-0" aria-label="ホール全体を表示">
                                    <img src="<?php echo esc_url(get_theme_file_uri('images/facilities/main-hall/main.jpg')); ?>" alt="メインホール 全体" width="150" height="100">
                                </button>
                                <button class="hall-card__thumb" data-image="main-1" aria-label="祭壇を表示">
                                    <img src="<?php echo esc_url(get_theme_file_uri('images/facilities/main-hall/altar.jpg')); ?>" alt="メインホール 祭壇" width="150" height="100">
                                </button>
                                <button class="hall-card__thumb" data-image="main-2" aria-label="座席を表示">
                                    <img src="<?php echo esc_url(get_theme_file_uri('images/facilities/main-hall/seating.jpg')); ?>" alt="メインホール 座席" width="150" height="100">
                                </button>
                                <button class="hall-card__thumb" data-image="main-3" aria-label="内装を表示">
                                    <img src="<?php echo esc_url(get_theme_file_uri('images/facilities/main-hall/interior.jpg')); ?>" alt="メインホール 内装" width="150" height="100">
                                </button>
                            </div>
                        </div>
                        -->
                        <div class="hall-card__content">
                            <div class="hall-card__header">
                                <h3 class="hall-card__title">メインホール</h3>
                                <div class="hall-card__capacity">
                                    <i class="fas fa-users" aria-hidden="true"></i>
                                    <span>最大350名収容</span>
                                </div>
                            </div>
                            <div class="hall-card__location">
                                <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                                <span>1階</span>
                            </div>
                            <p class="hall-card__description">
                                厳かな雰囲気の中で、多くの参列者様をお迎えできる大ホール。
                                最新の音響・映像設備を完備し、故人様の思い出を美しく演出いたします。
                            </p>
                            <ul class="hall-card__features">
                                <li class="hall-card__feature">
                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                    <span>バリアフリー対応</span>
                                </li>
                                <li class="hall-card__feature">
                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                    <span>大型スクリーン完備</span>
                                </li>
                                <li class="hall-card__feature">
                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                    <span>最新音響システム</span>
                                </li>
                                <li class="hall-card__feature">
                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                    <span>専用控室付き</span>
                                </li>
                            </ul>
                        </div>
                    </article>

                    <!-- Middle Hall -->
                    <article class="hall-card hall-card--middle" data-hall="middle">
                        <!-- TODO: 画像が用意でき次第、以下のコメントを解除してプレースホルダーを削除 -->
                        <div class="hall-card__gallery hall-card__gallery--placeholder">
                            <i class="fas fa-image" aria-hidden="true"></i>
                            <span>画像準備中</span>
                        </div>
                        <!-- 画像用意後に復元するギャラリー
                        <div class="hall-card__gallery">
                            <div class="hall-card__main-image">
                                <img src="<?php echo esc_url(get_theme_file_uri('images/facilities/middle-hall/main.jpg')); ?>"
                                     alt="中ホール（2F・100名収容）"
                                     loading="lazy"
                                     decoding="async"
                                     width="800"
                                     height="500">
                            </div>
                            <div class="hall-card__thumbnails">
                                <button class="hall-card__thumb active" data-image="middle-0" aria-label="ホール全体を表示">
                                    <img src="<?php echo esc_url(get_theme_file_uri('images/facilities/middle-hall/main.jpg')); ?>" alt="中ホール 全体" width="150" height="100">
                                </button>
                                <button class="hall-card__thumb" data-image="middle-1" aria-label="祭壇を表示">
                                    <img src="<?php echo esc_url(get_theme_file_uri('images/facilities/middle-hall/altar.jpg')); ?>" alt="中ホール 祭壇" width="150" height="100">
                                </button>
                                <button class="hall-card__thumb" data-image="middle-2" aria-label="座席を表示">
                                    <img src="<?php echo esc_url(get_theme_file_uri('images/facilities/middle-hall/seating.jpg')); ?>" alt="中ホール 座席" width="150" height="100">
                                </button>
                                <button class="hall-card__thumb" data-image="middle-3" aria-label="内装を表示">
                                    <img src="<?php echo esc_url(get_theme_file_uri('images/facilities/middle-hall/interior.jpg')); ?>" alt="中ホール 内装" width="150" height="100">
                                </button>
                            </div>
                        </div>
                        -->
                        <div class="hall-card__content">
                            <div class="hall-card__header">
                                <h3 class="hall-card__title">中ホール</h3>
                                <div class="hall-card__capacity">
                                    <i class="fas fa-users" aria-hidden="true"></i>
                                    <span>最大100名収容</span>
                                </div>
                            </div>
                            <div class="hall-card__location">
                                <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                                <span>2階</span>
                            </div>
                            <p class="hall-card__description">
                                家族葬から一般葬まで幅広く対応できる中規模ホール。
                                温かみのある空間で、アットホームなお別れの時間をお過ごしいただけます。
                            </p>
                            <ul class="hall-card__features">
                                <li class="hall-card__feature">
                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                    <span>エレベーター完備</span>
                                </li>
                                <li class="hall-card__feature">
                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                    <span>親族控室隣接</span>
                                </li>
                                <li class="hall-card__feature">
                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                    <span>音響・映像設備</span>
                                </li>
                                <li class="hall-card__feature">
                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                    <span>自然光の入る明るい空間</span>
                                </li>
                            </ul>
                        </div>
                    </article>

                    <!-- Multi-purpose Hall -->
                    <article class="hall-card hall-card--multi" data-hall="multi">
                        <!-- TODO: 画像が用意でき次第、以下のコメントを解除してプレースホルダーを削除 -->
                        <div class="hall-card__gallery hall-card__gallery--placeholder">
                            <i class="fas fa-image" aria-hidden="true"></i>
                            <span>画像準備中</span>
                        </div>
                        <!-- 画像用意後に復元するギャラリー
                        <div class="hall-card__gallery">
                            <div class="hall-card__main-image">
                                <img src="<?php echo esc_url(get_theme_file_uri('images/facilities/multi-hall/main.jpg')); ?>"
                                     alt="多目的ホール（10〜210名収容）"
                                     loading="lazy"
                                     decoding="async"
                                     width="800"
                                     height="500">
                            </div>
                            <div class="hall-card__thumbnails">
                                <button class="hall-card__thumb active" data-image="multi-0" aria-label="ホール全体を表示">
                                    <img src="<?php echo esc_url(get_theme_file_uri('images/facilities/multi-hall/main.jpg')); ?>" alt="多目的ホール 全体" width="150" height="100">
                                </button>
                                <button class="hall-card__thumb" data-image="multi-1" aria-label="祭壇を表示">
                                    <img src="<?php echo esc_url(get_theme_file_uri('images/facilities/multi-hall/altar.jpg')); ?>" alt="多目的ホール 祭壇" width="150" height="100">
                                </button>
                                <button class="hall-card__thumb" data-image="multi-2" aria-label="座席を表示">
                                    <img src="<?php echo esc_url(get_theme_file_uri('images/facilities/multi-hall/seating.jpg')); ?>" alt="多目的ホール 座席" width="150" height="100">
                                </button>
                                <button class="hall-card__thumb" data-image="multi-3" aria-label="内装を表示">
                                    <img src="<?php echo esc_url(get_theme_file_uri('images/facilities/multi-hall/interior.jpg')); ?>" alt="多目的ホール 内装" width="150" height="100">
                                </button>
                            </div>
                        </div>
                        -->
                        <div class="hall-card__content">
                            <div class="hall-card__header">
                                <h3 class="hall-card__title">多目的ホール</h3>
                                <div class="hall-card__capacity">
                                    <i class="fas fa-users" aria-hidden="true"></i>
                                    <span>10〜20名収容</span>
                                </div>
                            </div>
                            <div class="hall-card__location">
                                <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                                <span>1階・2階</span>
                            </div>
                            <p class="hall-card__description">
                                様々な規模に対応可能な多目的ホール。
                                直葬から家族葬、一般葬まで、ご希望に合わせてレイアウトを変更いたします。
                            </p>
                            <ul class="hall-card__features">
                                <li class="hall-card__feature">
                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                    <span>可変レイアウト対応</span>
                                </li>
                                <li class="hall-card__feature">
                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                    <span>少人数から大人数まで</span>
                                </li>
                                <li class="hall-card__feature">
                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                    <span>プライベート空間確保</span>
                                </li>
                                <li class="hall-card__feature">
                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                    <span>法要・偲ぶ会にも対応</span>
                                </li>
                            </ul>
                        </div>
                    </article>
                </div>

                <!-- Equipment Section -->
                <div class="facilities__equipment">
                    <h3 class="facilities__subtitle">充実の設備</h3>
                    <div class="equipment-grid">
                        <div class="equipment-item">
                            <div class="equipment-item__icon">
                                <i class="fas fa-temperature-high"></i>
                            </div>
                            <h4 class="equipment-item__title">全館冷暖房</h4>
                            <p class="equipment-item__desc">快適な室温管理で、季節を問わずご利用いただけます</p>
                        </div>
                        <div class="equipment-item">
                            <div class="equipment-item__icon">
                                <i class="fas fa-bed"></i>
                            </div>
                            <h4 class="equipment-item__title">通夜室・仮眠室</h4>
                            <p class="equipment-item__desc">故人様と最後の夜をお過ごしいただける宿泊施設</p>
                        </div>
                        <div class="equipment-item">
                            <div class="equipment-item__icon">
                                <i class="fas fa-shower"></i>
                            </div>
                            <h4 class="equipment-item__title">バスルーム</h4>
                            <p class="equipment-item__desc">シャワー・バスタブ完備の清潔な浴室</p>
                        </div>
                        <div class="equipment-item">
                            <div class="equipment-item__icon">
                                <i class="fas fa-spray-can"></i>
                            </div>
                            <h4 class="equipment-item__title">パウダールーム</h4>
                            <p class="equipment-item__desc">お化粧直しなどにご利用いただける専用スペース</p>
                        </div>
                        <div class="equipment-item">
                            <div class="equipment-item__icon">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <h4 class="equipment-item__title">キッチン</h4>
                            <p class="equipment-item__desc">お料理の温め直しや簡単な調理が可能</p>
                        </div>
                        <div class="equipment-item">
                            <div class="equipment-item__icon">
                                <i class="fas fa-wheelchair"></i>
                            </div>
                            <h4 class="equipment-item__title">身障者用トイレ</h4>
                            <p class="equipment-item__desc">車椅子対応の広々としたトイレを各階に設置</p>
                        </div>
                        <div class="equipment-item">
                            <div class="equipment-item__icon">
                                <i class="fas fa-lock"></i>
                            </div>
                            <h4 class="equipment-item__title">コインロッカー</h4>
                            <p class="equipment-item__desc">貴重品を安全に保管できるロッカー完備</p>
                        </div>
                        <div class="equipment-item">
                            <div class="equipment-item__icon">
                                <i class="fas fa-parking"></i>
                            </div>
                            <h4 class="equipment-item__title">大駐車場</h4>
                            <p class="equipment-item__desc">200台収容可能な無料駐車場完備</p>
                        </div>
                    </div>
                </div>

                <!-- Parking Section -->
                <div class="facilities__parking">
                    <h3 class="facilities__subtitle">アクセス・駐車場のご案内</h3>
                    <div class="parking-info">
                        <div class="parking-info__map">
                            <img src="<?php echo esc_url(get_theme_file_uri('images/facilities/parking/overview.jpg')); ?>"
                                 alt="株式会社光和 駐車場全景（200台収容）"
                                 loading="lazy"
                                 decoding="async"
                                 width="800"
                                 height="400">
                        </div>
                        <div class="parking-info__details">
                            <h4 class="parking-info__title">
                                <i class="fas fa-car" aria-hidden="true"></i>
                                大駐車場完備
                            </h4>
                            <ul class="parking-info__list">
                                <li class="parking-info__item">
                                    <strong>収容台数：</strong>200台（無料）
                                </li>
                                <li class="parking-info__item">
                                    <strong>営業時間：</strong>24時間
                                </li>
                                <li class="parking-info__item">
                                    <strong>大型バス：</strong>駐車可能
                                </li>
                            </ul>
                            <a href="#contact" class="btn btn--primary">
                                <i class="fas fa-phone" aria-hidden="true"></i>
                                施設見学のご予約
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Funeral Information Section -->
        <section class="funeral-info" id="funeral-info" aria-labelledby="funeral-info-title">
            <div class="container">
                <header class="section-header">
                    <h2 class="section-title" id="funeral-info-title">
                        <span class="section-title__main">葬儀のご案内</span>
                        <span class="section-title__sub">Funeral Information</span>
                    </h2>
                    <p class="section-description">
                        初めての方でも安心してご利用いただけるよう、<br>
                        葬儀の流れやマナー、よくあるご質問をまとめました。
                    </p>
                </header>

                <!-- Funeral Flow Section -->
                <div class="funeral-info__content">
                    <div class="funeral-info__timeline" id="flow">
                        <h3>葬儀の流れ</h3>
                        <p class="funeral-info__intro">
                            お葬式で後悔しないために<br>
                            <span class="funeral-info__accent">葬儀の流れや知識</span>を事前に知っておきましょう
                        </p>
                        
                        <!-- Timeline Header -->
                        <div class="p-flow__header">
                            <div class="p-flow__phase">亡くなる前～直後</div>
                            <div class="p-flow__phase">葬儀中</div>
                            <div class="p-flow__phase">葬儀直後～葬儀後</div>
                        </div>
                        
                        <!-- Timeline Flow -->
                        <ul class="p-flow__list">
                            <li class="p-flow__listItem">
                                <div class="p-flow__listItemLink">
                                    <span class="p-flow__number">1</span>
                                    <span class="p-flow__text">危篤・臨終</span>
                                </div>
                            </li>
                            <li class="p-flow__listItem">
                                <div class="p-flow__listItemLink">
                                    <span class="p-flow__number">2</span>
                                    <span class="p-flow__text">ご逝去</span>
                                </div>
                            </li>
                            <li class="p-flow__listItem">
                                <div class="p-flow__listItemLink">
                                    <span class="p-flow__number">3</span>
                                    <span class="p-flow__text">葬儀社手配</span>
                                </div>
                            </li>
                            <li class="p-flow__listItem">
                                <div class="p-flow__listItemLink">
                                    <span class="p-flow__number">4</span>
                                    <span class="p-flow__text">ご遺体搬送</span>
                                </div>
                            </li>
                            <li class="p-flow__listItem">
                                <div class="p-flow__listItemLink">
                                    <span class="p-flow__number">5</span>
                                    <span class="p-flow__text">ご遺体安置</span>
                                </div>
                            </li>
                            <li class="p-flow__listItem">
                                <div class="p-flow__listItemLink">
                                    <span class="p-flow__number">6</span>
                                    <span class="p-flow__text">家族との打合せ</span>
                                </div>
                            </li>
                            <li class="p-flow__listItem">
                                <div class="p-flow__listItemLink p-flow__listItemLink--separation">
                                    <span class="p-flow__number">7</span>
                                    <span class="p-flow__text">葬儀社との打合せ</span>
                                </div>
                            </li>
                            <li class="p-flow__listItem">
                                <div class="p-flow__listItemLink">
                                    <span class="p-flow__number">8</span>
                                    <span class="p-flow__text">通夜</span>
                                </div>
                            </li>
                            <li class="p-flow__listItem">
                                <div class="p-flow__listItemLink">
                                    <span class="p-flow__number">9</span>
                                    <span class="p-flow__text">納棺</span>
                                </div>
                            </li>
                            <li class="p-flow__listItem">
                                <div class="p-flow__listItemLink">
                                    <span class="p-flow__number">10</span>
                                    <span class="p-flow__text">出棺</span>
                                </div>
                            </li>
                            <li class="p-flow__listItem">
                                <div class="p-flow__listItemLink">
                                    <span class="p-flow__number">11</span>
                                    <span class="p-flow__text">火葬・収骨</span>
                                </div>
                            </li>
                            <li class="p-flow__listItem">
                                <div class="p-flow__listItemLink">
                                    <span class="p-flow__number">12</span>
                                    <span class="p-flow__text">葬儀・告別式</span>
                                </div>
                            </li>
                            <li class="p-flow__listItem">
                                <div class="p-flow__listItemLink p-flow__listItemLink--separation">
                                    <span class="p-flow__number">13</span>
                                    <span class="p-flow__text">初七日法要・精進落とし</span>
                                </div>
                            </li>
                            <li class="p-flow__listItem">
                                <div class="p-flow__listItemLink">
                                    <span class="p-flow__number">14</span>
                                    <span class="p-flow__text">後飾りと諸手続き</span>
                                </div>
                            </li>
                            <li class="p-flow__listItem">
                                <div class="p-flow__listItemLink">
                                    <span class="p-flow__number">15</span>
                                    <span class="p-flow__text">四十九日・納骨</span>
                                </div>
                            </li>
                        </ul>
                        
                        <!-- More Info Link -->
                        <!-- <div class="timeline-more">
                            <a href="flowchart.html" class="timeline-more__link">
                                <span class="timeline-more__accent">葬儀の流れについて詳しく見る</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div> -->
                    </div>
                    <!-- Manners Section -->
                    <div class="funeral-info__manners" id="manner">
                        <h3>葬儀のマナー</h3>
                        <div class="manners-grid">
                        <!-- Dress Code -->
                        <article class="manner-card">
                            <div class="manner-card__icon">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <h4 class="manner-card__title">服装マナー</h4>
                            <div class="manner-card__content">
                                <h5>男性</h5>
                                <ul>
                                    <li>黒のフォーマルスーツ</li>
                                    <li>白無地のワイシャツ</li>
                                    <li>黒無地のネクタイ</li>
                                    <li>黒の靴・靴下</li>
                                </ul>
                                <h5>女性</h5>
                                <ul>
                                    <li>黒のフォーマルウェア</li>
                                    <li>肌の露出を控える</li>
                                    <li>アクセサリーは控えめに</li>
                                    <li>黒のストッキング・靴</li>
                                </ul>
                            </div>
                        </article>

                        <!-- Condolence Money -->
                        <article class="manner-card">
                            <div class="manner-card__icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <h4 class="manner-card__title">香典マナー</h4>
                            <div class="manner-card__content">
                                <h5>表書き</h5>
                                <ul>
                                    <li>仏式：「御香典」「御仏前」</li>
                                    <li>神式：「御玉串料」「御榊料」</li>
                                    <li>キリスト教：「御花料」</li>
                                </ul>
                                <h5>金額の目安</h5>
                                <ul>
                                    <li>親族：3〜10万円</li>
                                    <li>友人・知人：5千〜1万円</li>
                                    <li>会社関係：5千〜1万円</li>
                                </ul>
                            </div>
                        </article>

                        <!-- Incense Offering -->
                        <article class="manner-card">
                            <div class="manner-card__icon">
                                <i class="fas fa-hands-praying"></i>
                            </div>
                            <h4 class="manner-card__title">焼香の作法</h4>
                            <div class="manner-card__content">
                                <h5>焼香の手順</h5>
                                <ol>
                                    <li>遺族に一礼</li>
                                    <li>祭壇に向かって一礼</li>
                                    <li>抹香をつまむ</li>
                                    <li>額に押しいただく</li>
                                    <li>香炉に静かに落とす</li>
                                    <li>合掌・一礼</li>
                                    <li>遺族に一礼して戻る</li>
                                </ol>
                                <p class="manner-card__note">
                                    ※宗派により回数が異なります（1〜3回）
                                </p>
                            </div>
                        </article>

                        <!-- Language -->
                        <article class="manner-card">
                            <div class="manner-card__icon">
                                <i class="fas fa-comments"></i>
                            </div>
                            <h4 class="manner-card__title">言葉遣い・挨拶</h4>
                            <div class="manner-card__content">
                                <h5>お悔やみの言葉</h5>
                                <ul>
                                    <li>「この度はご愁傷様でございます」</li>
                                    <li>「心よりお悔やみ申し上げます」</li>
                                    <li>「お力落としのことと存じます」</li>
                                </ul>
                                <h5>避けるべき言葉</h5>
                                <ul>
                                    <li>重ね言葉（重ね重ね、たびたび）</li>
                                    <li>直接的な表現（死ぬ、生きる）</li>
                                    <li>不吉な言葉（苦しむ、迷う）</li>
                                </ul>
                            </div>
                        </article>
                    </div>
                </div>
            </div>    
        </section>

        <!-- FAQ Section -->
        <section class="faq" id="faq" aria-labelledby="faq-title">
            <div class="container">
                <header class="section-header">
                    <h2 class="section-title" id="faq-title">
                        <span class="section-title__main">よくあるご質問</span>
                        <span class="section-title__sub">Frequently Asked Questions</span>
                    </h2>
                    <p class="section-description">
                        お客様からよくいただくご質問をまとめました。<br>
                        ご不明な点がございましたら、お気軽にお問い合わせください。
                    </p>
                </header>

                <div class="faq-content">
                    <div class="faq-category">
                        <h3 class="faq-category__title">葬儀について</h3>
                        <div class="faq-items">
                            <details class="faq-item">
                                <summary class="faq-item__question">
                                    <i class="fas fa-question-circle"></i>
                                    <span>葬儀の費用はどのくらいかかりますか？</span>
                                </summary>
                                <div class="faq-item__answer">
                                    <p>葬儀の費用は、ご希望される葬儀の形式や規模によって異なります。当ホールでは、ご予算やご要望に合わせて、様々なプランをご用意しております。</p>
                                    <p>具体的な料金につきましては、<a href="#plans" class="faq-link">葬儀プラン一覧</a>をご覧いただくか、無料でお見積りを作成させていただきますので、お気軽にご相談ください。アルファ倶楽部会員様には特別価格もございます。</p>
                                </div>
                            </details>
                            <details class="faq-item">
                                <summary class="faq-item__question">
                                    <i class="fas fa-question-circle"></i>
                                    <span>事前相談は可能ですか？</span>
                                </summary>
                                <div class="faq-item__answer">
                                    <p>はい、事前相談を承っております。葬儀の流れやプラン、費用について詳しくご説明いたします。事前にご相談いただくことで、いざという時も安心してお任せいただけます。</p>
                                    <a href="<?php echo esc_url(home_url('/soudan/')); ?>" class="faq-link faq-link--cta">
                                        <i class="fas fa-certificate" aria-hidden="true"></i>
                                        <span>全日本葬祭業協同組合連合会認定の専門相談員が親身に対応いたします</span>
                                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </details>
                            <details class="faq-item">
                                <summary class="faq-item__question">
                                    <i class="fas fa-question-circle"></i>
                                    <span>24時間対応していますか？</span>
                                </summary>
                                <div class="faq-item__answer">
                                    <p>はい、お電話は24時間365日受け付けております。深夜・早朝の時間帯はスタッフが対応できない場合がございますが、着信を確認次第、速やかに折り返しご連絡いたしますのでご安心ください。</p>
                                    <p>緊急のご連絡はフリーダイヤル <a href="tel:0120-077-508" class="faq-link">0120-077-508</a> までお願いいたします。</p>
                                </div>
                            </details>
                        </div>
                    </div>

                    <div class="faq-category">
                        <h3 class="faq-category__title">施設・設備について</h3>
                        <div class="faq-items">
                            <details class="faq-item">
                                <summary class="faq-item__question">
                                    <i class="fas fa-question-circle"></i>
                                    <span>駐車場はありますか？</span>
                                </summary>
                                <div class="faq-item__answer">
                                    <p>はい、200台収容可能な無料駐車場を完備しております。大型バスも駐車可能です。</p>
                                </div>
                            </details>
                            <details class="faq-item">
                                <summary class="faq-item__question">
                                    <i class="fas fa-question-circle"></i>
                                    <span>宿泊は可能ですか？</span>
                                </summary>
                                <div class="faq-item__answer">
                                    <p>はい、宿泊が可能です。通夜室・仮眠室を完備しており、故人様と最後の夜をゆっくりお過ごしいただけます。</p>
                                    <p>館内にはバスルーム（シャワー・バスタブ完備）やパウダールーム、キッチンもございますので、ご遠方からお越しの方も安心してご利用いただけます。</p>
                                </div>
                            </details>
                        </div>
                    </div>
                </div>

                <div class="faq-contact">
                    <p class="faq-contact__text">その他ご不明な点がございましたら、お気軽にご相談ください。</p>
                    <div class="funeral-info__cta-buttons">
                        <a href="<?php echo esc_url(home_url('/soudan/')); ?>" class="btn btn--primary btn--large">
                            <i class="fas fa-user-tie" aria-hidden="true"></i>
                            <span>葬儀事前相談</span>
                        </a>
                    </div>
                    <div class="faq-contact__certification">
                        <i class="fas fa-certificate"></i>
                        <p class="faq-contact__certification-text">
                            全日本葬祭業協同組合連合会認定の専門相談員が<br>
                            親身になってご相談を承ります
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Customer Voices Section -->
        <section class="customer-voices" id="customer-voices" aria-labelledby="customer-voices-title">
            <div class="container">
                <header class="section-header">
                    <h2 class="section-title" id="customer-voices-title">
                        <span class="section-title__main">お客様の声</span>
                        <span class="section-title__sub">Customer Voices</span>
                    </h2>
                    <p class="section-description">
                        株式会社光和をご利用いただいたお客様からの<br>
                        心温まるメッセージをご紹介いたします
                    </p>
                </header>

                <div class="customer-voices__content">
                    <!-- Voice Card 1 -->
                    <article class="voice-card">
                        <div class="voice-card__header">
                            <div class="voice-card__customer">
                                <div class="voice-card__avatar">
                                    <span>S.T</span>
                                </div>
                                <div class="voice-card__info">
                                    <p class="voice-card__name">S.T様（60代・女性）</p>
                                    <p class="voice-card__location">飯田市在住</p>
                                </div>
                            </div>
                            <div class="voice-card__rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <div class="voice-card__plan">
                            <span class="voice-card__plan-label">ご利用プラン</span>
                            <span class="voice-card__plan-name">家族葬</span>
                        </div>
                        <div class="voice-card__content">
                            <i class="fas fa-quote-left voice-card__quote"></i>
                            <p class="voice-card__message">
                                突然の父の訃報で何も分からない状態でしたが、
                                スタッフの方々が親身になって寄り添ってくださいました。
                                父らしい温かいお見送りができ、家族一同感謝しております。
                                特に、思い出の品を飾るコーナーを作っていただいたことが
                                とても嬉しかったです。本当にありがとうございました。
                            </p>
                        </div>
                        <time class="voice-card__date" datetime="2024-03">2024年3月</time>
                    </article>

                    <!-- Voice Card 2 -->
                    <article class="voice-card">
                        <div class="voice-card__header">
                            <div class="voice-card__customer">
                                <div class="voice-card__avatar">
                                    <span>M.K</span>
                                </div>
                                <div class="voice-card__info">
                                    <p class="voice-card__name">M.K様（50代・男性）</p>
                                    <p class="voice-card__location">飯田市在住</p>
                                </div>
                            </div>
                            <div class="voice-card__rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <div class="voice-card__plan">
                            <span class="voice-card__plan-label">ご利用プラン</span>
                            <span class="voice-card__plan-name">一般葬</span>
                        </div>
                        <div class="voice-card__content">
                            <i class="fas fa-quote-left voice-card__quote"></i>
                            <p class="voice-card__message">
                                母の葬儀でお世話になりました。
                                生前から「明るく送り出してほしい」と言っていた母の希望を
                                叶えていただき、参列者の方々からも
                                「素晴らしい式だった」とお言葉をいただきました。
                                細やかな心配りと丁寧な対応に心から感謝申し上げます。
                            </p>
                        </div>
                        <time class="voice-card__date" datetime="2024-02">2024年2月</time>
                    </article>

                    <!-- Voice Card 3 -->
                    <article class="voice-card">
                        <div class="voice-card__header">
                            <div class="voice-card__customer">
                                <div class="voice-card__avatar">
                                    <span>Y.H</span>
                                </div>
                                <div class="voice-card__info">
                                    <p class="voice-card__name">Y.H様（70代・女性）</p>
                                    <p class="voice-card__location">喬木村在住</p>
                                </div>
                            </div>
                            <div class="voice-card__rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <div class="voice-card__plan">
                            <span class="voice-card__plan-label">ご利用サービス</span>
                            <span class="voice-card__plan-name">事前相談</span>
                        </div>
                        <div class="voice-card__content">
                            <i class="fas fa-quote-left voice-card__quote"></i>
                            <p class="voice-card__message">
                                終活の一環として事前相談を利用しました。
                                エンディングノートの書き方から葬儀の流れまで、
                                分かりやすく説明していただきました。
                                費用についても明確で、家族に負担をかけない準備ができて
                                安心しています。定期的に相談に乗っていただけるのも心強いです。
                            </p>
                        </div>
                        <time class="voice-card__date" datetime="2024-01">2024年1月</time>
                    </article>


                    <!-- Voice Card 5 -->
                    <article class="voice-card voice-card--featured">
                        <div class="voice-card__header">
                            <div class="voice-card__customer">
                                <div class="voice-card__avatar">
                                    <span>A.T</span>
                                </div>
                                <div class="voice-card__info">
                                    <p class="voice-card__name">A.T様（60代・女性）</p>
                                    <p class="voice-card__location">豊丘村在住</p>
                                </div>
                            </div>
                            <div class="voice-card__rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <div class="voice-card__plan">
                            <span class="voice-card__plan-label">ご利用プラン</span>
                            <span class="voice-card__plan-name">家族葬</span>
                        </div>
                        <div class="voice-card__content">
                            <i class="fas fa-quote-left voice-card__quote"></i>
                            <p class="voice-card__message">
                                我が家は特定の宗教を信仰しておらず、
                                葬儀ができるのか不安でした。
                                相談したところ「無宗教でも心のこもったお別れはできます」と
                                親身に対応してくださり、故人が好きだった音楽を流しながら
                                家族で思い出を語り合う温かい式を行うことができました。
                                宗教にとらわれない自由な形の葬儀を叶えてくださり、本当に感謝しています。
                            </p>
                        </div>
                        <time class="voice-card__date" datetime="2023-12">2023年12月</time>
                    </article>
                </div>

                <!-- CTA Section -->
                <!-- <div class="customer-voices__cta">
                    <p class="customer-voices__cta-text">
                        お客様の声をもっと見る
                    </p>
                    <a href="#" class="btn btn--secondary">
                        <i class="fas fa-comments"></i>
                        すべての声を見る
                    </a>
                </div> -->
            </div>
        </section>

        <!-- Contact CTA Section -->
        <section class="contact-cta-section" id="contact" aria-labelledby="contact-title">
            <div class="container">
                <div class="alpha-club__contact-cta">
                    <div class="contact-cta__overlay">
                        <div class="contact-cta__header">
                            <h3 class="contact-cta__title" id="contact-title">
                                <i class="fas fa-phone-volume"></i>
                                お問い合わせ・ご相談
                            </h3>
                            <p class="contact-cta__subtitle">
                                葬儀に関するご質問やご不明な点など<br />
                                まずはお気軽にお問い合わせください。
                            </p>
                        </div>

                        <div class="contact-cta__options">
                            <div class="contact-option">
                                <h4 class="contact-option__title">お電話でのお問い合わせ</h4>
                                <div class="contact-option__content">
                                    <p class="contact-option__hours">24時間365日受付</p>
                                    <a href="tel:0120-077-508" class="contact-option__phone">
                                        <i class="fas fa-phone"></i>
                                        0120-077-508
                                    </a>
                                </div>
                            </div>

                            <div class="contact-option">
                                <h4 class="contact-option__title">WEBからのお問い合わせ</h4>
                                <div class="contact-option__content">
                                    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="contact-option__button">
                                        <i class="fas fa-envelope"></i>
                                        <span>お問い合わせフォームへ</span>
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php get_sidebar(); ?>

<?php get_footer(); ?>