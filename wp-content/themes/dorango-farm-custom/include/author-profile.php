<?php
$sns_links = get_sns_links();
?>
<aside class="content-box author-profile stack stack--gap1 u-mt3-pc u-mt3-sp" aria-label="この記事を書いた人">
	<p class="author-profile__name">この記事を書いた人：管理人ほーりー</p>
	<p class="author-profile__meta">畜産・動物系の学校卒 / 愛玩動物飼養管理士2級</p>
	<p class="author-profile__bio">ボールパイソンやコーンスネークなどヘビの飼育・繁殖経験をもとに、飼育方法やケージ・保温器具選びなど初心者にもわかりやすく発信しています。</p>
	<ul class="author-profile__links">
		<?php foreach ($sns_links as $sns) : ?>
			<li class="author-profile__link-item">
				<a class="text-link" href="<?php echo esc_url($sns['href']); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($sns['label']); ?></a>
			</li>
		<?php endforeach; ?>
	</ul>
</aside>
