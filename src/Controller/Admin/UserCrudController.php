<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Model\UserRoles;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_SUPER_ADMIN')]
class UserCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
                 ->update(Crud::PAGE_INDEX, Action::NEW,
                     fn (Action $action): Action => $action->setLabel('Créer un utilisateur')
                 )->update(Crud::PAGE_INDEX, Action::EDIT,
                     fn (Action $action): Action => $action->setLabel("Editer l'utilisateur")
                 )->update(Crud::PAGE_INDEX, Action::DELETE,
                     fn (Action $action): Action => $action->setLabel("Supprimer l'utilisateur")
                 )->update(Crud::PAGE_EDIT, Action::SAVE_AND_RETURN,
                     fn (Action $action): Action => $action->setLabel("Sauvegarder l'utilisateur")
                 )->update(Crud::PAGE_EDIT, Action::SAVE_AND_CONTINUE,
                     fn (Action $action): Action => $action->setLabel("Sauvegarder et continuer l'édition")
                 )->update(Crud::PAGE_NEW, Action::SAVE_AND_RETURN,
                     fn (Action $action): Action => $action->setLabel("Créer l'utilisateur")
                 )->update(Crud::PAGE_NEW, Action::SAVE_AND_ADD_ANOTHER,
                     fn (Action $action): Action => $action->setLabel('Créer puis créer un autre utilisateur')
                 );
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
                 ->setPageTitle('index', 'Listing des utilisateurs')
                 ->setPageTitle('new', "Création d'un utilisateur")
                 ->setPageTitle('edit', "Edition d'un utilisateur")
                 ->setEntityLabelInSingular('Utilisateur')
                 ->setEntityLabelInPlural('Utilisateurs');
    }

    public function configureFields(string $pageName): iterable
    {
        $id = IntegerField::new('id')->onlyOnIndex();
        $uid = TextField::new('uid')->setDisabled();
        $estAdmin = BooleanField::new('estAdmin');
        $estSuperviseur = BooleanField::new('estSuperviseur');
        $displayName = TextField::new('displayName')->setLabel('Nom complet')->setDisabled();
        $mail =  TextField::new('mail')->setLabel('Courriel')->setDisabled();
        $recevoirMail = BooleanField::new('recevoirMail')->hideOnIndex()->hideOnDetail()->hideOnForm();
        $eduPersonAffiliations = ChoiceField::new('eduPersonAffiliations')->setLabel('Affiliations')->setDisabled()
                                       ->setFormType(ChoiceType::class)
                                       ->setFormTypeOption('expanded', false)
                                       ->setFormTypeOption('multiple', true)
                                       ->setFormTypeOption('mapped', true)
                                       ->setChoices(UserRoles::$choicesEduAffiliations);
        $applications = AssociationField::new("applications")
                                       ->setFormTypeOptionIfNotSet('by_reference', false);// merci apphancer!!! https://github.com/EasyCorp/EasyAdminBundle/issues/860

        if ($pageName == Crud::PAGE_NEW)
            $uid->setDisabled(false);

        return [$id, $uid, $estAdmin, $estSuperviseur, $displayName, $mail, $recevoirMail, $eduPersonAffiliations, $applications];
    }
}
