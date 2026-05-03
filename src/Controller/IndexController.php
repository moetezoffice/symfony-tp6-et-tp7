<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\Category;
use App\Entity\CategorySearch;
use App\Entity\PriceSearch;
use App\Entity\PropertySearch;
use App\Form\ArticleType;
use App\Form\CategorySearchType;
use App\Form\CategoryType;
use App\Form\PriceSearchType;
use App\Form\PropertySearchType;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/')]
class IndexController extends AbstractController
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    #[Route('', name: 'article_index', methods: ['GET', 'POST'])]
    #[Route('', name: 'article_list', methods: ['GET', 'POST'])]
    public function index(Request $request, ArticleRepository $articleRepository): Response
    {
        $propertySearch = new PropertySearch();
        $form = $this->createForm(PropertySearchType::class, $propertySearch);
        $form->handleRequest($request);

        $nom = $propertySearch->getNom();
        $articles = $nom ? $articleRepository->findBy(['nom' => $nom]) : $articleRepository->findAll();

        return $this->render('articles/index.html.twig', [
            'articles' => $articles,
            'form' => $form,
        ]);
    }

    #[Route('/article/save', name: 'article_save', methods: ['GET'])]
    public function save(): Response
    {
        $article = new Article();
        $article->setNom('Article de test');
        $article->setPrix('100');

        $this->entityManager->persist($article);
        $this->entityManager->flush();

        return $this->redirectToRoute('article_index');
    }

    #[Route('/article/new', name: 'article_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $article = new Article();
        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($article);
            $this->entityManager->flush();

            return $this->redirectToRoute('article_index');
        }

        return $this->render('articles/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/category/newCat', name: 'new_category', methods: ['GET', 'POST'])]
    public function newCategory(Request $request): Response
    {
        $category = new Category();
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($category);
            $this->entityManager->flush();

            return $this->redirectToRoute('article_index');
        }

        return $this->render('articles/newCategory.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/article/search/category', name: 'article_search_category', methods: ['GET', 'POST'])]
    public function searchByCategory(Request $request, ArticleRepository $articleRepository): Response
    {
        $categorySearch = new CategorySearch();
        $form = $this->createForm(CategorySearchType::class, $categorySearch);
        $form->handleRequest($request);

        $articles = [];
        if ($form->isSubmitted() && $form->isValid()) {
            $category = $categorySearch->getCategory();
            $articles = $category ? $articleRepository->findBy(['category' => $category]) : $articleRepository->findAll();
        }

        return $this->render('articles/searchCategory.html.twig', [
            'articles' => $articles,
            'form' => $form,
        ]);
    }

    #[Route('/article/search/price', name: 'article_search_price', methods: ['GET', 'POST'])]
    public function searchByPrice(Request $request, ArticleRepository $articleRepository): Response
    {
        $priceSearch = new PriceSearch();
        $form = $this->createForm(PriceSearchType::class, $priceSearch);
        $form->handleRequest($request);

        $articles = [];
        if ($form->isSubmitted() && $form->isValid()) {
            $minPrice = $priceSearch->getMinPrice();
            $maxPrice = $priceSearch->getMaxPrice();

            foreach ($articleRepository->findAll() as $article) {
                $prix = (float) $article->getPrix();
                $passesMin = $minPrice === null || $prix >= $minPrice;
                $passesMax = $maxPrice === null || $prix <= $maxPrice;

                if ($passesMin && $passesMax) {
                    $articles[] = $article;
                }
            }
        }

        return $this->render('articles/searchPrice.html.twig', [
            'articles' => $articles,
            'form' => $form,
        ]);
    }

    #[Route('/article/{id}', name: 'article_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Article $article): Response
    {
        return $this->render('articles/show.html.twig', [
            'article' => $article,
        ]);
    }

    #[Route('/article/edit/{id}', name: 'article_edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function edit(Request $request, Article $article): Response
    {
        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();

            return $this->redirectToRoute('article_index');
        }

        return $this->render('articles/edit.html.twig', [
            'article' => $article,
            'form' => $form,
        ]);
    }

    #[Route('/article/delete/{id}', name: 'article_delete', methods: ['POST', 'DELETE'], requirements: ['id' => '\d+'])]
    public function delete(Request $request, Article $article): Response
    {
        if ($this->isCsrfTokenValid('delete_article_' . $article->getId(), (string) $request->request->get('_token'))) {
            $this->entityManager->remove($article);
            $this->entityManager->flush();
        }

        return $this->redirectToRoute('article_index');
    }
}
