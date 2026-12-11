<?php get_header(); ?>

<main id="main-content" tabindex="-1">
    <!-- sub Hero Section -->
    <section class="sub-hero" aria-labelledby="sub-hero-title">
      <div class="container">
        <div class="sub-hero__content">
          <h1 id="sub-hero-title" class="sub-hero__title">
            <span class="sub-hero__subtitle">GENERAL FUNERAL PLAN</span>
            <span class="sub-hero__maintitle">一般葬プラン</span>
          </h1>
          <p class="sub-hero__text">
            故人様に相応しい、心のこもったお見送り<br />
            お客様のご要望に合わせて、最適なプランをお選びいただけます
            <span class="sub-hero__highlight">
              <i class="fas fa-crown"></i>
              アルファ倶楽部会員様は特別価格でご提供いたします
            </span>
          </p>
        </div>
      </div>
    </section>

    <!-- Plan Cards Section -->
    <section class="plans">

        <div class="plans__grid">
          <!-- 雪月花プラン -->
          <div class="plan-card plan-card--premium">
            <div class="plan-card__image">
              <img src="<?php echo esc_url( get_theme_file_uri( 'images/plans/setugekka.webp' ) ); ?>" alt="雪月花プランの祭壇" width="1200" height="503" loading="lazy" decoding="async">
            </div>
            
            <div class="plan-card__header">
              <h3 class="plan-card__title">雪月花</h3>
              <p class="plan-card__subtitle">シンプルで上品なプラン</p>
            </div>

            <div class="plan-card__content">
              <div class="plan-card__pricing">
                <div class="pricing-tier pricing-tier--alpha">
                  <div class="pricing-tier__label">アルファ会員様</div>
                  <div class="pricing-tier__prices">
                    <div class="price price--main">705,000円<span class="price--excluding-tax">【税抜】</span></div>
                    <div class="price price--tax">（税込775,500円）</div>
                  </div>
                </div>
                <div class="pricing-tier pricing-tier--heart">
                  <div class="pricing-tier__label">ハートライフ会員様</div>
                  <div class="pricing-tier__prices">
                    <div class="price price--main">750,000円<span class="price--excluding-tax">【税抜】</span></div>
                    <div class="price price--tax">（税込825,000円）</div>
                  </div>
                </div>
                <div class="pricing-tier pricing-tier--general">
                  <div class="pricing-tier__label">通常価格</div>
                  <div class="pricing-tier__prices">
                    <div class="price price--main">800,000円<span class="price--excluding-tax">【税抜】</span></div>
                    <div class="price price--tax">（税込880,000円）</div>
                  </div>
                </div>
              </div>
              
            </div>
          </div>

          <!-- 花水木プラン -->
          <div class="plan-card plan-card--standard">
            <div class="plan-card__image">
              <img src="<?php echo esc_url( get_theme_file_uri( 'images/plans/hanamizuki.webp' ) ); ?>" alt="花水木プランの祭壇" width="1200" height="507" loading="lazy" decoding="async">
            </div>
            
            <div class="plan-card__header">
              <h3 class="plan-card__title">花水木</h3>
              <p class="plan-card__subtitle">バランスの取れたプラン</p>
            </div>

            <div class="plan-card__content">
              <div class="plan-card__pricing">
                <div class="pricing-tier pricing-tier--alpha">
                  <div class="pricing-tier__label">アルファ会員様</div>
                  <div class="pricing-tier__prices">
                    <div class="price price--main">805,000円<span class="price--excluding-tax">【税抜】</span></div>
                    <div class="price price--tax">（税込885,500円）</div>
                  </div>
                </div>
                <div class="pricing-tier pricing-tier--heart">
                  <div class="pricing-tier__label">ハートライフ会員様</div>
                  <div class="pricing-tier__prices">
                    <div class="price price--main">850,000円<span class="price--excluding-tax">【税抜】</span></div>
                    <div class="price price--tax">（税込935,000円）</div>
                  </div>
                </div>
                <div class="pricing-tier pricing-tier--general">
                  <div class="pricing-tier__label">通常価格</div>
                  <div class="pricing-tier__prices">
                    <div class="price price--main">900,000円<span class="price--excluding-tax">【税抜】</span></div>
                    <div class="price price--tax">（税込990,000円）</div>
                  </div>
                </div>
              </div>
              
            </div>
          </div>

          <!-- 胡蝶蘭プラン -->
          <div class="plan-card plan-card--basic">
            <div class="plan-card__image">
              <img src="<?php echo esc_url( get_theme_file_uri( 'images/plans/kochouran.webp' ) ); ?>" alt="胡蝶蘭プランの祭壇" width="1200" height="506" loading="lazy" decoding="async">
            </div>
            
            <div class="plan-card__header">
              <h3 class="plan-card__title">胡蝶蘭</h3>
              <p class="plan-card__subtitle">最高品質のお見送り</p>
            </div>

            <div class="plan-card__content">
              <div class="plan-card__pricing">
                <div class="pricing-tier pricing-tier--alpha">
                  <div class="pricing-tier__label">アルファ会員様</div>
                  <div class="pricing-tier__prices">
                    <div class="price price--main">1,105,000円<span class="price--excluding-tax">【税抜】</span></div>
                    <div class="price price--tax">（税込1,215,500円）</div>
                  </div>
                </div>
                <div class="pricing-tier pricing-tier--heart">
                  <div class="pricing-tier__label">ハートライフ会員様</div>
                  <div class="pricing-tier__prices">
                    <div class="price price--main">1,150,000円<span class="price--excluding-tax">【税抜】</span></div>
                    <div class="price price--tax">（税込1,265,000円）</div>
                  </div>
                </div>
                <div class="pricing-tier pricing-tier--general">
                  <div class="pricing-tier__label">通常価格円</div>
                  <div class="pricing-tier__prices">
                    <div class="price price--main">1,200,000<span class="price--excluding-tax">【税抜】</span></div>
                    <div class="price price--tax">（税込1,320,000円）</div>
                  </div>
                </div>
              </div>
              
            </div>
          </div>

          <!-- 花なしプラン -->
          <div class="plan-card plan-card--minimal">
            <!-- 花なしプランは光プランと同じ祭壇画像を使用（先方指示） -->
            <div class="plan-card__image">
              <img src="<?php echo esc_url( get_theme_file_uri( 'images/plans/hikari.webp' ) ); ?>" alt="花なしプランの祭壇" width="1200" height="577" loading="lazy" decoding="async">
            </div>
            
            <div class="plan-card__header">
              <h3 class="plan-card__title">花なし</h3>
              <p class="plan-card__subtitle">必要最小限のプラン</p>
            </div>

            <div class="plan-card__content">
              <div class="plan-card__pricing">
                <div class="pricing-tier pricing-tier--alpha">
                  <div class="pricing-tier__label">アルファ会員様</div>
                  <div class="pricing-tier__prices">
                    <div class="price price--main">455,000円<span class="price--excluding-tax">【税抜】</span></div>
                    <div class="price price--tax">（税込500,500円）</div>
                  </div>
                </div>
                <div class="pricing-tier pricing-tier--heart">
                  <div class="pricing-tier__label">ハートライフ会員様</div>
                  <div class="pricing-tier__prices">
                    <div class="price price--main">500,000円<span class="price--excluding-tax">【税抜】</span></div>
                    <div class="price price--tax">（税込550,000円）</div>
                  </div>
                </div>
                <div class="pricing-tier pricing-tier--general">
                  <div class="pricing-tier__label">通常価格</div>
                  <div class="pricing-tier__prices">
                    <div class="price price--main">550,000円<span class="price--excluding-tax">【税抜】</span></div>
                    <div class="price price--tax">（税込605,000円）</div>
                  </div>
                </div>
              </div>
              
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Plan Features Section -->
    <section class="plan-features">
      <div class="container">
        <div class="plan-features__header">
          <h2 class="section-title">一般葬プランに含まれるご葬儀の流れ</h2>
          <p class="section-description">どのプランをお選びいただいても、大切な方を心を込めてお見送りするための基本的なサービスが含まれています</p>
        </div>
        
        <div class="plan-features__flow">
          <div class="flow-item">
            <div class="flow-item__number">1</div>
            <div class="flow-item__icon">
              <i class="fas fa-home"></i>
            </div>
            <h3 class="flow-item__title">お迎え</h3>
            <p class="flow-item__description">ご指定の場所へお迎えに上がります</p>
          </div>
          
          <div class="flow-arrow">
            <i class="fas fa-chevron-right"></i>
          </div>
          
          <div class="flow-item">
            <div class="flow-item__number">2</div>
            <div class="flow-item__icon">
              <i class="fas fa-bed"></i>
            </div>
            <h3 class="flow-item__title">ご安置</h3>
            <p class="flow-item__description">安置施設にて大切にお預かりします</p>
          </div>
          
          <div class="flow-arrow">
            <i class="fas fa-chevron-right"></i>
          </div>
          
          <div class="flow-item">
            <div class="flow-item__number">3</div>
            <div class="flow-item__icon">
              <i class="fas fa-moon"></i>
            </div>
            <h3 class="flow-item__title">通夜式</h3>
            <p class="flow-item__description">故人様との最後の夜を過ごします</p>
          </div>
          
          <div class="flow-arrow">
            <i class="fas fa-chevron-right"></i>
          </div>
          
          <div class="flow-item">
            <div class="flow-item__number">4</div>
            <div class="flow-item__icon">
              <i class="fas fa-hands-praying"></i>
            </div>
            <h3 class="flow-item__title">告別式</h3>
            <p class="flow-item__description">最後のお別れの儀式を執り行います</p>
          </div>
          
          <div class="flow-arrow">
            <i class="fas fa-chevron-right"></i>
          </div>
          
          <div class="flow-item">
            <div class="flow-item__number">5</div>
            <div class="flow-item__icon">
              <i class="fas fa-fire"></i>
            </div>
            <h3 class="flow-item__title">火葬</h3>
            <p class="flow-item__description">火葬場にて荼毘に付します</p>
          </div>
          
          <div class="flow-arrow">
            <i class="fas fa-chevron-right"></i>
          </div>
          
          <div class="flow-item">
            <div class="flow-item__number">6</div>
            <div class="flow-item__icon">
              <i class="fas fa-dove"></i>
            </div>
            <h3 class="flow-item__title">葬儀</h3>
            <p class="flow-item__description">心を込めた葬儀を執り行います</p>
          </div>
        </div>

        <div class="plan-features__note">
          <p><i class="fas fa-info-circle"></i> プランによって祭壇の装飾や会場の規模などが異なります。<br />
            詳細はお問い合わせください。</p>
        </div>
      </div>
    </section>

    <!-- Recommendation Section -->
    <section class="recommendation">
      <div class="container">
        <div class="recommendation__header">
          <h2 class="section-title">一般葬プランはこのような方におすすめ</h2>
          <p class="section-description">故人様をしっかりとお見送りしたい方に選ばれています</p>
        </div>
        
        <div class="recommendation__points">
          <div class="point-card">
            <div class="point-card__number">Point 1</div>
            <div class="point-card__icon">
              <i class="fas fa-users"></i>
            </div>
            <h3 class="point-card__title">多くの方に参列いただきたい</h3>
            <p class="point-card__description">
              親族だけでなく、友人・知人・職場の方など、故人様と関わりのあった多くの方々にお別れの機会を設けたい方に最適です。
            </p>
          </div>
          
          <div class="point-card">
            <div class="point-card__number">Point 2</div>
            <div class="point-card__icon">
              <i class="fas fa-heart"></i>
            </div>
            <h3 class="point-card__title">伝統的な葬儀を大切にしたい</h3>
            <p class="point-card__description">
              通夜式・告別式をしっかりと執り行い、日本の伝統的な葬儀の形式を重んじながら、心を込めてお見送りしたい方におすすめです。
            </p>
          </div>
          
          <div class="point-card">
            <div class="point-card__number">Point 3</div>
            <div class="point-card__icon">
              <i class="fas fa-book-open"></i>
            </div>
            <h3 class="point-card__title">故人様の人生を振り返りたい</h3>
            <p class="point-card__description">
              祭壇を華やかに飾り、故人様の思い出の品を飾るなど、その方らしい葬儀で人生の最後を彩りたい方に選ばれています。
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Plan Includes Section -->
    <section class="plan-includes">
      <div class="container">
        <div class="plan-includes__header">
          <h2 class="section-title">一般葬プランに含まれるもの</h2>
          <p class="section-description">葬儀に必要な基本的なものがすべて含まれています</p>
        </div>
        
        <!-- TODO: 画像が用意でき次第、以下のコメントを解除してプレースホルダーを削除 -->
        <div class="plan-includes__content plan-includes__content--placeholder">
          <i class="fas fa-image" aria-hidden="true"></i>
          <span>画像準備中</span>
        </div>
        <!-- 画像用意後に復元
        <div class="plan-includes__content">
          <img
            src="<?php echo esc_url(get_theme_file_uri('images/plan.png')); ?>"
            alt="一般葬プランに含まれる内容"
            class="plan-includes__image"
          />
        </div>
        -->
      </div>
    </section>

    <!-- Plan Comparison Table Section -->
    <section class="plan-comparison">
      <div class="container">
        <div class="plan-comparison__header">
          <h2 class="section-title">プラン比較表</h2>
          <p class="section-description">各プランの内容と価格を比較してご検討ください</p>
          <p class="plan-comparison__note">※価格はすべて税込み表示です</p>
        </div>
        
        <div class="plan-comparison__wrapper">
          <table class="plan-comparison__table">
            <thead>
              <tr>
                <th class="plan-comparison__header-cell plan-comparison__header-cell--feature">
                  <span>プラン内容</span>
                </th>
                <th class="plan-comparison__header-cell plan-comparison__header-cell--premium">
                  <div class="plan-comparison__plan-header">
                    <span class="plan-comparison__plan-name">雪月花</span>
                    <span class="plan-comparison__plan-subtitle">シンプルで上品なプラン</span>
                  </div>
                </th>
                <th class="plan-comparison__header-cell plan-comparison__header-cell--standard">
                  <div class="plan-comparison__plan-header">
                    <span class="plan-comparison__plan-name">花水木</span>
                    <span class="plan-comparison__plan-subtitle">バランスの取れたプラン</span>
                  </div>
                </th>
                <th class="plan-comparison__header-cell plan-comparison__header-cell--basic">
                  <div class="plan-comparison__plan-header">
                    <span class="plan-comparison__plan-name">胡蝶蘭</span>
                    <span class="plan-comparison__plan-subtitle">最高品質のお見送り</span>
                  </div>
                </th>
                <th class="plan-comparison__header-cell plan-comparison__header-cell--minimal">
                  <div class="plan-comparison__plan-header">
                    <span class="plan-comparison__plan-name">花なし</span>
                    <span class="plan-comparison__plan-subtitle">必要最小限のプラン</span>
                  </div>
                </th>
              </tr>
            </thead>
            <tbody>
              <!-- 価格行 -->
              <tr class="plan-comparison__row plan-comparison__row--price">
                <td class="plan-comparison__cell plan-comparison__cell--feature">
                  <strong>アルファ会員価格</strong>
                </td>
                <td class="plan-comparison__cell plan-comparison__cell--premium">
                  <div class="plan-comparison__price">
                    <span class="plan-comparison__price-main">775,500円</span>
                  </div>
                </td>
                <td class="plan-comparison__cell plan-comparison__cell--standard">
                  <div class="plan-comparison__price">
                    <span class="plan-comparison__price-main">885,500円</span>
                  </div>
                </td>
                <td class="plan-comparison__cell plan-comparison__cell--basic">
                  <div class="plan-comparison__price">
                    <span class="plan-comparison__price-main">1,215,500円</span>
                  </div>
                </td>
                <td class="plan-comparison__cell plan-comparison__cell--minimal">
                  <div class="plan-comparison__price">
                    <span class="plan-comparison__price-main">500,500円</span>
                  </div>
                </td>
              </tr>
              
              <tr class="plan-comparison__row plan-comparison__row--price">
                <td class="plan-comparison__cell plan-comparison__cell--feature">
                  <strong>ハートライフ会員価格</strong>
                </td>
                <td class="plan-comparison__cell plan-comparison__cell--premium">
                  <div class="plan-comparison__price">
                    <span class="plan-comparison__price-main">825,000円</span>
                  </div>
                </td>
                <td class="plan-comparison__cell plan-comparison__cell--standard">
                  <div class="plan-comparison__price">
                    <span class="plan-comparison__price-main">935,000円</span>
                  </div>
                </td>
                <td class="plan-comparison__cell plan-comparison__cell--basic">
                  <div class="plan-comparison__price">
                    <span class="plan-comparison__price-main">1,265,000円</span>
                  </div>
                </td>
                <td class="plan-comparison__cell plan-comparison__cell--minimal">
                  <div class="plan-comparison__price">
                    <span class="plan-comparison__price-main">550,000円</span>
                  </div>
                </td>
              </tr>
              
              <tr class="plan-comparison__row plan-comparison__row--price">
                <td class="plan-comparison__cell plan-comparison__cell--feature">
                  <strong>一般価格</strong>
                </td>
                <td class="plan-comparison__cell plan-comparison__cell--premium">
                  <div class="plan-comparison__price">
                    <span class="plan-comparison__price-main">880,000円</span>
                  </div>
                </td>
                <td class="plan-comparison__cell plan-comparison__cell--standard">
                  <div class="plan-comparison__price">
                    <span class="plan-comparison__price-main">990,000円</span>
                  </div>
                </td>
                <td class="plan-comparison__cell plan-comparison__cell--basic">
                  <div class="plan-comparison__price">
                    <span class="plan-comparison__price-main">1,320,000円</span>
                  </div>
                </td>
                <td class="plan-comparison__cell plan-comparison__cell--minimal">
                  <div class="plan-comparison__price">
                    <span class="plan-comparison__price-main">605,000円</span>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        
        <!-- モバイル用比較表 -->
        <div class="plan-comparison__mobile">
          <!-- 雪月花プラン -->
          <div class="plan-comparison__mobile-card plan-comparison__mobile-card--premium">
            <div class="plan-comparison__mobile-header">
              <h3 class="plan-comparison__mobile-title">雪月花</h3>
              <p class="plan-comparison__mobile-subtitle">シンプルで上品なプラン</p>
              <div class="plan-comparison__mobile-prices">
                <div class="plan-comparison__mobile-price-row">
                  <span class="plan-comparison__mobile-price-label">アルファ会員</span>
                  <div class="plan-comparison__mobile-price">
                    <span class="plan-comparison__price-main">775,500円</span>
                  </div>
                </div>
                <div class="plan-comparison__mobile-price-row">
                  <span class="plan-comparison__mobile-price-label">ハートライフ会員</span>
                  <div class="plan-comparison__mobile-price">
                    <span class="plan-comparison__price-main">825,000円</span>
                  </div>
                </div>
                <div class="plan-comparison__mobile-price-row">
                  <span class="plan-comparison__mobile-price-label">一般価格</span>
                  <div class="plan-comparison__mobile-price">
                    <span class="plan-comparison__price-main">880,000円</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- 花水木プラン -->
          <div class="plan-comparison__mobile-card plan-comparison__mobile-card--standard">
            <div class="plan-comparison__mobile-header">
              <h3 class="plan-comparison__mobile-title">花水木</h3>
              <p class="plan-comparison__mobile-subtitle">バランスの取れたプラン</p>
              <div class="plan-comparison__mobile-prices">
                <div class="plan-comparison__mobile-price-row">
                  <span class="plan-comparison__mobile-price-label">アルファ会員</span>
                  <div class="plan-comparison__mobile-price">
                    <span class="plan-comparison__price-main">935,000円</span>
                  </div>
                </div>
                <div class="plan-comparison__mobile-price-row">
                  <span class="plan-comparison__mobile-price-label">ハートライフ会員</span>
                  <div class="plan-comparison__mobile-price">
                    <span class="plan-comparison__price-main">990,000円</span>
                  </div>
                </div>
                <div class="plan-comparison__mobile-price-row">
                  <span class="plan-comparison__mobile-price-label">一般価格</span>
                  <div class="plan-comparison__mobile-price">
                    <span class="plan-comparison__price-main">990,000円</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- 胡蝶蘭プラン -->
          <div class="plan-comparison__mobile-card plan-comparison__mobile-card--basic">
            <div class="plan-comparison__mobile-header">
              <h3 class="plan-comparison__mobile-title">胡蝶蘭</h3>
              <p class="plan-comparison__mobile-subtitle">最高品質のお見送り</p>
              <div class="plan-comparison__mobile-prices">
                <div class="plan-comparison__mobile-price-row">
                  <span class="plan-comparison__mobile-price-label">アルファ会員</span>
                  <div class="plan-comparison__mobile-price">
                    <span class="plan-comparison__price-main">1,215,500円</span>
                  </div>
                </div>
                <div class="plan-comparison__mobile-price-row">
                  <span class="plan-comparison__mobile-price-label">ハートライフ会員</span>
                  <div class="plan-comparison__mobile-price">
                    <span class="plan-comparison__price-main">1,265,000円</span>
                  </div>
                </div>
                <div class="plan-comparison__mobile-price-row">
                  <span class="plan-comparison__mobile-price-label">一般価格</span>
                  <div class="plan-comparison__mobile-price">
                    <span class="plan-comparison__price-main">1,320,000円</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- 花なしプラン -->
          <div class="plan-comparison__mobile-card plan-comparison__mobile-card--minimal">
            <div class="plan-comparison__mobile-header">
              <h3 class="plan-comparison__mobile-title">花なし</h3>
              <p class="plan-comparison__mobile-subtitle">必要最小限のプラン</p>
              <div class="plan-comparison__mobile-prices">
                <div class="plan-comparison__mobile-price-row">
                  <span class="plan-comparison__mobile-price-label">アルファ会員</span>
                  <div class="plan-comparison__mobile-price">
                    <span class="plan-comparison__price-main">500,500円</span>
                  </div>
                </div>
                <div class="plan-comparison__mobile-price-row">
                  <span class="plan-comparison__mobile-price-label">ハートライフ会員</span>
                  <div class="plan-comparison__mobile-price">
                    <span class="plan-comparison__price-main">550,000円</span>
                  </div>
                </div>
                <div class="plan-comparison__mobile-price-row">
                  <span class="plan-comparison__mobile-price-label">一般価格</span>
                  <div class="plan-comparison__mobile-price">
                    <span class="plan-comparison__price-main">605,000円</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Other Plan Link Section -->
    <section class="other-plan-link">
      <div class="container">
        <div class="other-plan-link__content">
          <div class="other-plan-link__icon">
            <i class="fas fa-users"></i>
          </div>
          <h2 class="other-plan-link__title">ご家族中心の温かい葬儀をお考えの方へ</h2>
          <p class="other-plan-link__description">
            少人数でゆっくりとお別れの時間を過ごしたい方には、家族葬プランがおすすめです。<br />
            親族中心の心温まる葬儀で、故人様との最後の時間を大切にお過ごしいただけます。
          </p>
          <a href="<?php echo esc_url(home_url('/family/')); ?>" class="btn btn--primary btn--large">
            <i class="fas fa-heart"></i>
            <span>家族葬プランを見る</span>
            <i class="fas fa-chevron-right"></i>
          </a>
        </div>
      </div>
    </section>

    <!-- Contact CTA Section -->
    <section
      class="contact-cta-section"
      id="contact"
      aria-labelledby="contact-title"
    >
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