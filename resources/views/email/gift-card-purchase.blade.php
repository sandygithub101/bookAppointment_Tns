<div linotype="" palatino="" style="width: 100%;  padding: 10px; background-color: #e5e5e5; margin: 0px; font-family: ">
<div style="width: 95%; max-width:850px; margin: 0px auto; background-color: #ffffff; font-size: 16px; padding: 10px; padding-bottom: 0px; border: 0px solid #fff;">
<div style="width: 90%; max-width:800px; margin: 0px auto; padding: 16px; font-size: 16px; text-align: justify;">
<center>
<p><img alt="" src="{{$mailData['image_url']}}" style="width: 80%; height: auto;" /></p>
</center>
<h3>Hello {{$mailData['recipient_name']}},</h3>
<p>{{$mailData['recipient_message']}}</p>
<p></p>

<center>
	<br />
	<strong>Gift Card Amount - ${{$mailData['gift_amount']}}</strong>
	<br />
	<br /><span style="font-size:11px;">Gift Card Number </span><br>
<a class="es-button" href="https://tipsandtoesstudio.ca/" rel="noreferrer" style="mso-style-priority: 100 !important; text-decoration: none; -webkit-text-size-adjust: none; -ms-text-size-adjust: none; mso-line-height-rule: exactly; font-family: lato, 'helvetica neue', helvetica, arial, sans-serif; font-size: 16px; color: #FFFFFF; border-style: solid; border-color: #D56B50; border-width: 10px 20px; display: inline-block; background: #D56B50; border-radius: 8px; font-weight: normal; font-style: normal; line-height: 24px; width: 200px; box-shadow: 0 0 15px #d56b50; text-align: center" target="_blank">{{$mailData['gift_card_number']}}</a></center>
<p>From<br><b>{{auth()->user()->name}}</b></p>
</div>
</div>
</div>

<div style="text-align: center; background-color: #fff; padding-top: 10px; padding-bottom: 10px; font-size: 8pt; font-family: sans-serif;">
<p style="text-align: center; text-decoration: none; color: #666;">
Copyright &copy; <?php echo date('Y');?> TipsandToes. All Rights Reserved
</p>
</div> 