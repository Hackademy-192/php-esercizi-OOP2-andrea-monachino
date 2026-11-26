<?php

abstract class Enchanter
{
    protected $hp;
    public $mana;

    abstract public function enchanter_setup($new_hp, $new_mana);
}

class Wizard extends Enchanter
{
    public function enchanter_setup($new_hp, $new_mana)
    {
        $hp_value = rand(1, $new_hp);
        $this->hp = $hp_value;
        $this->mana = $new_mana * 5;
    }
}

class Cleric extends Enchanter
{
    public function enchanter_setup($new_hp, $new_mana)
    {
        $hp_value = rand(1, $new_hp);
        $this->hp = $hp_value + 3;
        $this->mana = $new_mana;
    }
}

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

class Tome extends Left_Hand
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

class Staff extends Right_Hand
{
    public function right_hand_setup()
    {
        return 5;
    }
}

class Spiked_Mace extends Right_Hand
{
    public function right_hand_setup()
    {
        return 6;
    }
}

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

    public function __construct($new_alignment, Enchanter $new_role, Head $new_head, Chest $new_chest, Pants $new_pants, Left_Hand $new_left_hand, Right_Hand $new_right_hand)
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
    }
}

$giancarlo = new Character("N", new Wizard(), new Leather_Helmet(), new Leather_Chest(), new Leather_Pants(), new Tome(), new Staff());
$giancarlo->role->enchanter_setup(10, 5);
$giancarlo->build_setup();
print_r($giancarlo);

$gianpiero = new Character("N", new Cleric(), new Iron_Helmet(), new Iron_Chest(), new Iron_Pants(), new Shield(), new Spiked_Mace());
$gianpiero->role->enchanter_setup(12, 3);
$gianpiero->build_setup();
print_r($gianpiero);
