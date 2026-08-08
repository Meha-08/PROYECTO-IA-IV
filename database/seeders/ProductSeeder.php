<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductContact;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'title' => 'Sofá Modular Nordic',
                'description' => 'Sofá modular de 3 plazas con diseño nórdico minimalista. Tapizado en lino premium gris claro, patas de roble macizo. Configurable en múltiples posiciones.',
                'price' => 1299.99,
                'discount_price' => 1099.99,
                'discount_start' => now()->subDays(5),
                'discount_end' => now()->addDays(25),
                'is_active' => true,
                'category' => 'Sala de Estar',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAJO6lWecUFohHSKEbJ8sD4z9U6sAwqJP-PTRlRIXs6UqFQ5B7dVgR1kPl_JTagLkfLzs5UiQWfXW_APAfo5j0YxxlM6ljjIZCyugZvgOGOtpJyRHxKnT4MWOP97QQpnmKKyl5awY8qC9YPXNRz6sckwIp1JYaqdn0NGCy4C0nu-Qw73MLgdfMwLBmv75mHJFnAve8IUKQ2sg_3RH7JP5hS1I5v3T4YZd1KdMdrsRHXXlLUlcIv0FZAeunn1ToYPSzKUnOHOPhkUGsf',
                'contacts' => [
                    ['phone' => '0991234567', 'whatsapp' => '593991234567', 'contact_name' => 'María García'],
                    ['phone' => '0987654321', 'whatsapp' => '593987654321', 'contact_name' => 'Carlos López'],
                ],
            ],
            [
                'title' => 'Mesa de Comedor Industrial',
                'description' => 'Mesa para 6 personas con estructura de hierro negro mate y superficie de madera de pino reciclado. Estilo industrial contemporáneo.',
                'price' => 849.99,
                'discount_price' => null,
                'discount_start' => null,
                'discount_end' => null,
                'is_active' => true,
                'category' => 'Comedor',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDJCBBtE4SN-qJy03ShDK1OqLYSxktBP0w2Wcng3qkgF2d5gLKRsBpkqdKss-3qjXwAcBJfSYScPCZG59ZJiRMz3wtzFlpbDRiF-fn5Bwx5icI18U0UxlNMPzzEIveVhKP_lOETTphMLhliUiJtodndtdq6VUtQPzmgxCjtJWjcNlZ19exY8ir7efUilSFDiWkhS3VvyprlsXxUhsX6uiVUaf1TAUd9RuXFdDgr7oHlapXaN5f2FJBZ490VKCbRjIrfIuLmsHaPBqhq',
                'contacts' => [
                    ['phone' => '0991112233', 'whatsapp' => '593991112233', 'contact_name' => 'Ana Martínez'],
                ],
            ],
            [
                'title' => 'Lámpara de Pie Arco',
                'description' => 'Lámpara de pie con arco elegante, base de mármol blanco y estructura dorada. Pantalla de lino beige. Altura regulable hasta 2 metros.',
                'price' => 399.99,
                'discount_price' => 329.99,
                'discount_start' => now()->subDays(3),
                'discount_end' => now()->addDays(15),
                'is_active' => true,
                'category' => 'Sala de Estar',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB3GLx3jesf14nXqfovkTa9isH-KkvGp3rz5b1rBC5b85geQjX2085PmRrMxqNc3DByBw90dBxZZIlCFLHA6pwv-c6WMQFUgusxG4KMX896kdNKX3pL1qA4vRv0Q90XqTGPRUQeuGNksSZrIEMJYN087ysU2HhjRJvuBXyHvWk0ZY9O7TCUKQotHtW9DavkcO7YTFQXljqJ3KhNhFiFNoR7c4xkinrjhL5gjh0uSA6R1wG7VCyF-m0yDYJ7_z7fjiVc0I5vYVR6NB4u',
                'contacts' => [
                    ['phone' => '0994445566', 'whatsapp' => '593994445566', 'contact_name' => 'Pedro Sánchez'],
                    ['phone' => '0983332211', 'whatsapp' => '593983332211', 'contact_name' => 'Laura Díaz'],
                ],
            ],
            [
                'title' => 'Estantería Flotante 3 Módulos',
                'description' => 'Sistema de estantería flotante con 3 módulos de diferentes tamaños. MDF con acabado blanco mate. Soporte oculto incluido.',
                'price' => 279.99,
                'discount_price' => null,
                'discount_start' => null,
                'discount_end' => null,
                'is_active' => true,
                'category' => 'Oficina',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC-6dGYgLGGEFwhChDa4ivZXEqpJVaXiwFnrVKcyW73rdZa21R1dLaJj4R_r_b6AxH103kvBxcgAJgDxKfhYNso5jP0r_BkkBp3pJ8SaAjPJimmWbHsuxyUedRT1zksl4aoFP4QpGh6UBD58O5EjoVPdC0_hZwtjGHB47V-AbSZ71pV8PTyVO2M97kNtYJPfvFgaxck0vV0CpeAEKKL9vYrx3I2xsj-LziSlIY3YlPySDWn1ES6FlAsldSSOmvbVPTyJRUDYIAwOTGA',
                'contacts' => [
                    ['phone' => '0997778899', 'whatsapp' => '593997778899', 'contact_name' => 'Roberto Flores'],
                ],
            ],
            [
                'title' => 'Silla Ergonómica de Oficina',
                'description' => 'Silla ergonómica con soporte lumbar ajustable, reposacabezas y reposabrazos 4D. Malla transpirable y base de aluminio.',
                'price' => 549.99,
                'discount_price' => 449.99,
                'discount_start' => now()->subDays(1),
                'discount_end' => now()->addDays(30),
                'is_active' => true,
                'category' => 'Oficina',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBnmyUO4CrEpizZ-lKTp8odSsdvyhHlhHl8ZXZ_D5jQ6m305yKEU_YxiRHK0Ml3v1V1HTn4YuHUlaFh4dUGs8-HqROgJOi33idqwjpW2fbgQZe9mzZcZOY7uKKmNqhhRQ7Os-js20y_Ys-CeJs0qqDnV9ADUo3p7RFX4-8KR-jrRnV-pnnPgYkY3pFnS-6Dhpin9ZxloNiWm-4Y4o7yT9O14Z1_wDGV9czu2nkeAX_IaOGjdTWCNoLCCwf85NPCiA5sNiPgEgxEGmoB',
                'contacts' => [
                    ['phone' => '0995556677', 'whatsapp' => '593995556677', 'contact_name' => 'Sofía Ramírez'],
                ],
            ],
            [
                'title' => 'Juego de Salas Vintage',
                'description' => 'Set completo de sala: sofá de 2 plazas, sillón y mesa auxiliar. Estilo vintage con tapizado en terciopelo verde bosque.',
                'price' => 2199.99,
                'discount_price' => 1899.99,
                'discount_start' => now()->subDays(7),
                'discount_end' => now()->addDays(20),
                'is_active' => false,
                'category' => 'Sala de Estar',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBatwtnWQhwGa8nyGCvpaV7062-EbeaM3zjFtqCbLppYZrvgNhFbCa95KBicIeekIIVGT4mUlXxxEu3jqeHkKcXW86rGOfW7wrWhjV4xQCnEGcq3r97Ad7qgH1o1apwUDtpyQHC50YlNWxjYHtKPjCKNOJVJKNJ7TCFoUaqNGBqX5dGM7NeMf27DrukR7zCE1wWs__SA65m_pTDJdVucuCiBAP0YMscYKHNu8b43sM2XRnIdlXdGbYkxmNWSf_lwSeH6hpRAuah_u9S',
                'contacts' => [
                    ['phone' => '0992223344', 'whatsapp' => '593992223344', 'contact_name' => 'Diego Morales'],
                    ['phone' => '0981110099', 'whatsapp' => '593981110099', 'contact_name' => 'Camila Torres'],
                ],
            ],
            [
                'title' => 'Escritorio Minimalista',
                'description' => 'Escritorio de trabajo con cajón organizador y compartimento para cableado. Superficie de melamina blanca con patas de metal negro.',
                'price' => 459.99,
                'discount_price' => null,
                'discount_start' => null,
                'discount_end' => null,
                'is_active' => true,
                'category' => 'Oficina',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDJCBBtE4SN-qJy03ShDK1OqLYSxktBP0w2Wcng3qkgF2d5gLKRsBpkqdKss-3qjXwAcBJfSYScPCZG59ZJiRMz3wtzFlpbDRiF-fn5Bwx5icI18U0UxlNMPzzEIveVhKP_lOETTphMLhliUiJtodndtdq6VUtQPzmgxCjtJWjcNlZ19exY8ir7efUilSFDiWkhS3VvyprlsXxUhsX6uiVUaf1TAUd9RuXFdDgr7oHlapXaN5f2FJBZ490VKCbRjIrfIuLmsHaPBqhq',
                'contacts' => [
                    ['phone' => '0996667788', 'whatsapp' => '593996667788', 'contact_name' => 'Valentina Reyes'],
                ],
            ],
            [
                'title' => 'Cama King Size Maciza',
                'description' => 'Cama king size de madera maciza de pino con cabecero tallado. Incluye somier de láminas. Medidas: 200x180cm.',
                'price' => 1599.99,
                'discount_price' => 1349.99,
                'discount_start' => now()->subDays(10),
                'discount_end' => now()->addDays(10),
                'is_active' => true,
                'category' => 'Dormitorio',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBatwtnWQhwGa8nyGCvpaV7062-EbeaM3zjFtqCbLppYZrvgNhFbCa95KBicIeekIIVGT4mUlXxxEu3jqeHkKcXW86rGOfW7wrWhjV4xQCnEGcq3r97Ad7qgH1o1apwUDtpyQHC50YlNWxjYHtKPjCKNOJVJKNJ7TCFoUaqNGBqX5dGM7NeMf27DrukR7zCE1wWs__SA65m_pTDJdVucuCiBAP0YMscYKHNu8b43sM2XRnIdlXdGbYkxmNWSf_lwSeH6hpRAuah_u9S',
                'contacts' => [
                    ['phone' => '0998889900', 'whatsapp' => '593998889900', 'contact_name' => 'Andrés Vargas'],
                    ['phone' => '0984445566', 'whatsapp' => '593984445566', 'contact_name' => 'Isabel Castro'],
                ],
            ],
        ];

        foreach ($products as $productData) {
            $contacts = $productData['contacts'];
            unset($productData['contacts']);

            $product = Product::create($productData);

            foreach ($contacts as $contact) {
                $product->contacts()->create($contact);
            }
        }
    }
}
