<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$p = 'margin:0 0 16px;text-align:left;font-size:15px;line-height:1.6;color:#3c3c3c';
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="margin:0;padding:20px 10px;background:#f7f7f7;font-family:Helvetica,Arial,sans-serif">
	<div style="max-width:600px;margin:0 auto;background:#ffffff;border-top:6px solid #1c1652">
		<div style="padding:32px;text-align:left">
			<h1 style="margin:0 0 24px;text-align:left;font-size:24px;color:#1c1652">Vaša karta za DIGICON 2027</h1>

			<p style="<?php echo esc_attr( $p ); ?>">Poštovani,</p>
			<p style="<?php echo esc_attr( $p ); ?>">Hvala Vam na kupovini! U nastavku se nalazi Vaša karta za <strong>DIGICON 2027</strong>.</p>

			<div style="margin:24px 0;padding:20px;text-align:center;border:1px solid #dddddd">
				<?php echo wcqr_img( $order ); ?>
			</div>

			<p style="<?php echo esc_attr( $p ); ?>">Tačan datum, vreme i mesto održavanja konferencije još uvek nisu konačno potvrđeni. Čim budu objavljeni, poslaćemo Vam ažurirane informacije na ovaj mejl, a biće dostupne i na našim zvaničnim kanalima.</p>
			<p style="<?php echo esc_attr( $p ); ?>">Molimo Vas da kartu sačuvate i pokažete na ulazu (odštampanu ili na telefonu). Preporučujemo da dođete malo ranije kako biste izbegli gužvu.</p>
			<p style="<?php echo esc_attr( $p ); ?>"><strong>Karta važi za jedan ulaz</strong>, pa Vas molimo da je ne prosleđujete drugima.</p>
			<p style="<?php echo esc_attr( $p ); ?>">Ukoliko imate pitanja, slobodno odgovorite na ovaj mejl.</p>
			<p style="<?php echo esc_attr( $p ); ?>">Radujemo se Vašem dolasku!</p>
			<p style="<?php echo esc_attr( $p ); ?>">Srdačan pozdrav,<br><strong>F Digital</strong></p>
		</div>
	</div>
</body>
</html>