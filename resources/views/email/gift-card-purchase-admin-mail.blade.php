<div linotype="" palatino="" style="width: 100%;  padding: 10px; background-color: #e5e5e5; margin: 0px; font-family: ">
	<div style="width: 95%; max-width:850px; margin: 0px auto; background-color: #ffffff; font-size: 16px; padding: 10px; padding-bottom: 0px; border: 0px solid #fff;">
		<div style="width: 90%; max-width:800px; margin: 0px auto; padding: 16px; font-size: 16px; text-align: justify;">
			<table style="width:100%;border: 1px solid black;border-collapse: collapse;">
				<tr>
					<th style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">Gift Card Number</th>
					<td style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">{{$mailData['gift_card_number']}}</td>
				</tr>
				<tr>
					<th style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">Gift Card Amount</th>
					<td style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">CAD {{$mailData['gift_amount']}}</td>
				</tr>
				<tr>
					<th style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">Clover Transaction Id</th>
					<td style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">{{$mailData['clover_transaction_id']}}</td>
				</tr>
				<tr>
					<th style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">Clover refrence Number</th>
					<td style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">{{$mailData['clover_ref_num']}}</td>
				</tr>
				<tr>
					<th style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">Date/Time</th>
					<td style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">{{date('m/d/Y')}} {{date('h:i:s a')}}</td>
				</tr>
				<tr>
					<th style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">Sender Name</th>
					<td style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">{{$mailData['sender_name']}}</td>
				</tr>
				<tr>
					<th style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">Sender Email</th>
					<td style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">{{$mailData['sender_email']}}</td>
				</tr>
				<tr>
					<th style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">Recipient Name</th>
					<td style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">{{$mailData['recipient_name']}}</td>
				</tr>
				<tr>
					<th style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">Recipient Email</th>
					<td style="border: 1px solid black;border-collapse: collapse; padding: 5px;text-align: center;">{{$mailData['recipient_email']}}</td>
				</tr>
			</table>
		</div>
	</div>
</div>
<div style="text-align: center; background-color: #fff; padding-top: 10px; padding-bottom: 10px; font-size: 8pt; font-family: sans-serif;">
	<p style="text-align: center; text-decoration: none; color: #666;">
		Copyright &copy; <?php echo date('Y');?> TipsandToes. All Rights Reserved
	</p>
</div> 