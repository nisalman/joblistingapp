<?php
// src/Controller/JobController.php
namespace App\Controller;

use App\Entity\Job;
use App\Form\JobType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{
    Request, Response
};
use Symfony\Component\Routing\Annotation\Route;
use DateTimeImmutable;

#[Route('/job')]
class JobController extends AbstractController
{
    #[Route('/', name: 'job_index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        $jobs = $em->getRepository(Job::class)->findBy([], ['postedAt' => 'DESC']);
        return $this->render('job/index.html.twig', ['jobs' => $jobs]);
    }

    #[Route('/new', name: 'job_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $job = new Job();
        $job->setPostedAt(new DateTimeImmutable());
        $form = $this->createForm(JobType::class, $job);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($job);
            $em->flush();

            $this->addFlash('success', 'Job posted successfully!');
            return $this->redirectToRoute('job_index');
        }

        return $this->render('job/new.html.twig', [
            'form' => $form->createView(),
            'form_title' => 'Post a New Job',
            'button_label' => 'Post Job',
        ]);
    }

    #[Route('/{id}', name: 'job_show', methods: ['GET'])]
    public function show(Job $job): Response
    {
        return $this->render('job/show.html.twig', ['job' => $job]);
    }

    #[Route('/{id}/edit', name: 'job_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Job $job, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(JobType::class, $job);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Job updated successfully!');
            return $this->redirectToRoute('job_index');
        }

        return $this->render('job/edit.html.twig', [
            'form' => $form->createView(),
            'form_title' => 'Edit Job',
            'button_label' => 'Update Job',
        ]);
    }

    #[Route('/{id}', name: 'job_delete', methods: ['POST'])]
    public function delete(Request $request, Job $job, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$job->getId(), $request->request->get('_token'))) {
            $em->remove($job);
            $em->flush();
            $this->addFlash('success', 'Job deleted successfully!');
        }
        return $this->redirectToRoute('job_index');
    }
}
