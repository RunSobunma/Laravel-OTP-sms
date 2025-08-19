<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Vonage\Client\Exception\Request as VonageRequestException;

class notificationController extends Controller
{

    public function sendSmsNotification(Request $request)
    {
        try {
            $basic  = new \Vonage\Client\Credentials\Basic("1facbd90", "4VIWuzanxC3KbzUe");
            $client = new \Vonage\Client($basic);

            $response = $client->sms()->send(
                new \Vonage\SMS\Message\SMS("+855964166767", "MyBrand", random_int(100000, 999999) . " is your verification code. Please do not share this code.")
            );

            $message = $response->current();

            if ($message->getStatus() == 0) {
                echo "The message was sent successfully\n";
            } else {
                echo "The message failed with status: " . $message->getStatus() . "\n";
            }

        } catch (VonageRequestException $e) {
            echo "Vonage Error: " . $e->getMessage();
        } catch (\Exception $e) {
            echo "General Error: " . $e->getMessage();
        }
    }

}
