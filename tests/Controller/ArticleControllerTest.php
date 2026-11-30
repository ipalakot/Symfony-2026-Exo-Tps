<?php

namespace App\Tests\Controller;

use App\Entity\Article;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ArticleControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;
    /** @var EntityRepository<Article> $articleRepository */
    private EntityRepository $articleRepository;
    private string $path = '/article/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->articleRepository = $this->manager->getRepository(Article::class);

        foreach ($this->articleRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Article index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'article[titre]' => 'Testing',
            'article[date]' => 'Testing',
            'article[categorie]' => 'Testing',
            'article[auteur]' => 'Testing',
            'article[prix]' => 'Testing',
            'article[resume]' => 'Testing',
            'article[commentaire]' => 'Testing',
        ]);

        self::assertResponseRedirects('/article');

        self::assertSame(1, $this->articleRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }

    public function testShow(): void
    {
        $fixture = new Article();
        $fixture->setTitre('My Title');
        $fixture->setDate('My Title');
        $fixture->setCategorie('My Title');
        $fixture->setAuteur('My Title');
        $fixture->setPrix('My Title');
        $fixture->setResume('My Title');
        $fixture->setCommentaire('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Article');

        // Use assertions to check that the properties are properly displayed.
        $this->markTestIncomplete('This test was generated');
    }

    public function testEdit(): void
    {
        $fixture = new Article();
        $fixture->setTitre('Value');
        $fixture->setDate('Value');
        $fixture->setCategorie('Value');
        $fixture->setAuteur('Value');
        $fixture->setPrix('Value');
        $fixture->setResume('Value');
        $fixture->setCommentaire('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'article[titre]' => 'Something New',
            'article[date]' => 'Something New',
            'article[categorie]' => 'Something New',
            'article[auteur]' => 'Something New',
            'article[prix]' => 'Something New',
            'article[resume]' => 'Something New',
            'article[commentaire]' => 'Something New',
        ]);

        self::assertResponseRedirects('/article');

        $fixture = $this->articleRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getTitre());
        self::assertSame('Something New', $fixture[0]->getDate());
        self::assertSame('Something New', $fixture[0]->getCategorie());
        self::assertSame('Something New', $fixture[0]->getAuteur());
        self::assertSame('Something New', $fixture[0]->getPrix());
        self::assertSame('Something New', $fixture[0]->getResume());
        self::assertSame('Something New', $fixture[0]->getCommentaire());

        $this->markTestIncomplete('This test was generated');
    }

    public function testRemove(): void
    {
        $fixture = new Article();
        $fixture->setTitre('Value');
        $fixture->setDate('Value');
        $fixture->setCategorie('Value');
        $fixture->setAuteur('Value');
        $fixture->setPrix('Value');
        $fixture->setResume('Value');
        $fixture->setCommentaire('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/article');
        self::assertSame(0, $this->articleRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }
}
