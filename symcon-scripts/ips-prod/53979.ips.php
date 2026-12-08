<?php

declare(strict_types=1);

// https://www.jrustonapps.com/apps/my-lightning-tracker

// curl -H "Host: www.jrustonapps.net" -H "user-agent: My%20Lightning%20Tracker%20copy/1 CFNetwork/1333.0.4 Darwin/21.5.0" -H "accept: */*" -H "accept-language: de-DE,de;q=0.9" --compressed "https://www.jrustonapps.net/app-apis/lightning/get-current.php?showTime=20&region=europe&lastLat=51.46094293668534&lastLng=7.158511121089392&sentLat=51.461095434081706&sentLng=7.158327639809188&tzOffset=2&locale=DE"

// curl -H "Host: www.jrustonapps.net" -H "user-agent: My%20Lightning%20Tracker%20copy/1 CFNetwork/1333.0.4 Darwin/21.5.0" -H "accept: */*" -H "accept-language: de-DE,de;q=0.9" --compressed "https://www.jrustonapps.net/app-apis/lightning/get-current-v2.php?time=1654582042&region=europe&lastLat=51.46094293668534&lastLng=7.158511121089392&sentLat=51.461095434081706&sentLng=7.158327639809188&tzOffset=2&locale=DE"