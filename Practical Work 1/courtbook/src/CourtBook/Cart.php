<?php
/*
 * CourtBook - DFP40443 Practical Work 1
 * File: src/CourtBook/Cart.php
 * Description: Cart stored in the session.
 */

namespace CourtBook;

class Cart
{
    // All items in the cart.
    public function items()
    {
        if (isset($_SESSION['cart'])) {
            return $_SESSION['cart'];
        }
        return [];
    }

    // Add one item.
    public function add($item)
    {
        $_SESSION['cart'][] = $item;
    }

    // Remove one item by its position.
    public function remove($index)
    {
        if (isset($_SESSION['cart'][$index])) {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
        }
    }

    // How many items are in the cart.
    public function count()
    {
        return count($this->items());
    }

    // Add up the fee of every item.
    public function total()
    {
        $total = 0;
        foreach ($this->items() as $item) {
            $total = $total + $item['fee'];
        }
        return $total;
    }

    // Empty the cart.
    public function clear()
    {
        unset($_SESSION['cart']);
    }
}
