<?php

$url = "https://api.scryfall.com/sets";


$context = stream_context_create([
    "http" => [
        "header" => "User-Agent: SkillHeroesApp/1.0\r\nAccept: application/json\r\n"
    ]
]);

$response = file_get_contents($url, false, $context);
if ($response === false) {
    die("error met de data ophalen");
}


$data = json_decode($response, true);

$sets = $data['data'];

usort ($sets, function ($a, $b) {
    return ($a['released_at']) <=> ($b['released_at']);
});

$file = fopen("sets.csv", "w");

fputcsv($file, ["Code", "Name", "Released", "API_url", "Icon_url"]);

foreach ($sets as $set) {
  if (strlen($set['code']) > 3) {
    continue;
  }

    fputcsv($file, [
        $set['code'],
        $set['name'],
        $set['released_at'],
        $set['uri'],
        $set['icon_svg_uri']
    ]);
}
fclose($file);
?>