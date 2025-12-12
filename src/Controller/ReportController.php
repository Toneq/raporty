<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ExportReportRepository;
use App\Form\ReportFilterType;

class ReportController extends AbstractController
{
    #[Route('/reports', name: 'reports_index', methods: ['GET','POST'])]
    public function index(Request $request, ExportReportRepository $repo): Response
    {
        $locales = $repo->findDistinctLocales();
        $choices = [];
        foreach ($locales as $loc) {
            $choices[$loc] = $loc;
        }

        $form = $this->createForm(ReportFilterType::class, null, [
            'locales' => $choices,
            'method' => 'GET'
        ]);
        $form->handleRequest($request);

        $locale = null;
        $from = null;
        $to = null;

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $locale = $data['locale'] ?? null;
            $from = $data['from'] ?? null;
            $to = $data['to'] ?? null;

            if ($from instanceof \DateTimeInterface) {
                $from = \DateTimeImmutable::createFromMutable(\DateTime::createFromFormat('Y-m-d', $from->format('Y-m-d'))->setTime(0,0,0)) ?: $from;
            }
            if ($to instanceof \DateTimeInterface) {
                $to = (new \DateTimeImmutable($to->format('Y-m-d')))->setTime(23,59,59);
            }
        }

        $reports = $repo->findByFilters($locale, $from, $to);

        return $this->render('reports/index.html.twig', [
            'form' => $form->createView(),
            'reports' => $reports,
        ]);
    }
}
