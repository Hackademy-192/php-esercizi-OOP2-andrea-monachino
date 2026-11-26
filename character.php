<?php

// impostiamo la classe fighter base da dove far partire le altre fisiche
abstract class Fighter
{
    protected $hp;
    public $damage_bonus;

    abstract public function fighter_setup($new_hp, $new_db);
}

class Warrior extends Fighter
{
    public function fighter_setup($new_hp, $new_db)
    {
        $hp_value = rand(1, $new_hp);
        $this->hp = $hp_value;
        $this->damage_bonus = $new_db + 2;
    }
}

class Barbarian extends Fighter
{
    public function fighter_setup($new_hp, $new_db)
    {
        $hp_value = rand(1, $new_hp);
        $this->hp = $hp_value * 5;
        $this->damage_bonus = $new_db;
    }
}

// impostiamo l'armor
// elmo
abstract class Head
{
    abstract public function head_armor_setup();
}

class Leather_Helmet extends Head
{
    public function head_armor_setup()
    {
        return 2;
    }
}

class Iron_Helmet extends Head
{
    public function head_armor_setup()
    {
        return 4;
    }
}

// armatura
abstract class Chest
{
    abstract public function chest_armor_setup();
}

class Leather_Chest extends Chest
{
    public function chest_armor_setup()
    {
        return 5;
    }
}

class Iron_Chest extends Chest
{
    public function chest_armor_setup()
    {
        return 10;
    }
}

// gambali
abstract class Pants
{
    abstract public function pants_armor_setup();
}

class Leather_Pants extends Pants
{
    public function pants_armor_setup()
    {
        return 3;
    }
}

class Iron_Pants extends Pants
{
    public function pants_armor_setup()
    {
        return 6;
    }
}

// Left hand
abstract class Left_Hand
{
    abstract public function left_hand_setup();
}

class Shield extends Left_Hand
{
    public function left_hand_setup()
    {
        return 4;
    }
}

class Dagger extends Left_Hand
{
    public function left_hand_setup()
    {
        return 4;
    }
}

// Right hand
abstract class Right_Hand
{
    abstract public function right_hand_setup();
}

class Axe extends Right_Hand
{
    public function right_hand_setup()
    {
        return 5;
    }
}

class Long_Sword extends Right_Hand
{
    public function right_hand_setup()
    {
        return 6;
    }
}

// impostiamo la classe del character
class Character
{
    public $alignment;
    public $role;
    public $head;
    public $chest;
    public $pants;
    public $left_hand;
    public $right_hand;

    public $armor = 0;
    public $damage = 0;

    public function __construct($new_alignment, Fighter $new_role, Head $new_head, Chest $new_chest, Pants $new_pants, Left_Hand $new_left_hand, Right_Hand $new_right_hand)
    {
        $this->alignment = $new_alignment;
        $this->role = $new_role;
        $this->head = $new_head;
        $this->chest = $new_chest;
        $this->pants = $new_pants;
        $this->left_hand = $new_left_hand;
        $this->right_hand = $new_right_hand;
    }

    public function build_setup()
    {
        $this->armor += $this->head->head_armor_setup();
        $this->armor += $this->chest->chest_armor_setup();
        $this->armor += $this->pants->pants_armor_setup();
        $this->armor += $this->left_hand->left_hand_setup();
        $this->damage += $this->right_hand->right_hand_setup();
        $this->damage += $this->role->damage_bonus;
    }
}

$conan = new Character("N", new Barbarian(), new Iron_Helmet(), new Iron_Chest(), new Iron_Pants(), new Shield(), new Axe());
$conan->role->fighter_setup(12, 3);
$conan->build_setup();
print_r($conan);

$war = new Character("N", new Warrior(), new Leather_Helmet(), new Leather_Chest(), new Leather_Pants(), new Dagger(), new Long_Sword());
$war->role->fighter_setup(10, 5);
$war->build_setup();
print_r($war);
