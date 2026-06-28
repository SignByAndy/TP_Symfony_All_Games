<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
    return $this->render('admin/dashboard.html.twig');
    }


    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('All Games');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-newspaper');
        yield MenuItem::linkTo(EditorCrudController::class, 'Editor', 'fas fa-list');
        yield MenuItem::linkTo(GameCrudController::class, 'Game', 'fas fa-list');
        yield MenuItem::linkTo(GenreCrudController::class, 'Genre', 'fas fa-list');
        yield MenuItem::linkTo(ReviewCrudController::class, 'Review', 'fas fa-list');
        yield MenuItem::linkTo(UserCrudController::class, 'User', 'fas fa-list');
        yield MenuItem::linkTo(WishListItemCrudController::class, 'WishListItem', 'fas fa-list');
    }

}
