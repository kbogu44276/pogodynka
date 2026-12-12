<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use App\Entity\Measurement;
use App\Service\WeatherUtil;
use Symfony\Component\HttpFoundation\Response;

final class WeatherApiController extends AbstractController
{
    #[Route('/api/v1/weather', name: 'app_weather_api', methods: ['GET'])]
    public function index(
        #[MapQueryParameter] string $city,
        #[MapQueryParameter] string $country,
        WeatherUtil $util,
        #[MapQueryParameter] string $format = 'json',
        #[MapQueryParameter('twig')] bool $twig = false,
    ): Response
    {
        if (!in_array($format, ['json', 'csv'], true)) {
            return new Response('Invalid format', 400);
        }
        $measurements = $util->getWeatherForCountryAndCity($country, $city);
        if ($twig) {
            return $this->render(
                'weather_api/index.' . $format . '.twig',
                [
                    'city' => $city,
                    'country' => $country,
                    'measurements' => $measurements,
                ],
                new Response('', 200, [
                    'Content-Type' => $format === 'json'
                        ? 'application/json'
                        : 'text/csv',
                ])
            );
        }
        if($format === 'csv') {
            $csv = "city, country, date, celsius,fahrenheit\n";
            foreach ($measurements as $m) {
                $csv .= sprintf("%s,%s,%s,%s,%s\n",$city, $country,$m->getDate()->format('Y-m-d'),$m->getCelsius(),$m->getFahrenheit());
            }
            return new Response($csv, 200, ['Content-Type' => 'text/csv']);
        }
        return $this->json([
            'city' => $city,
            'country' => $country,
            'measurements' => array_map(fn(Measurement $m) => [
                'date' => $m->getDate()->format('Y-m-d'),
                'celsius' => $m->getCelsius(),
                'fahrenheit' => $m->getFahrenheit(),
            ], $measurements),
        ]);

    }
}
