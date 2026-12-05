<?php
/**
 * Tailwind placeholder layouts for the shared page skeleton.
 *
 * @package Shadcn_Child
 */

defined( 'ABSPATH' ) || exit;

if ( 'product' === $layout ) :
	?>
	<div class="grid gap-8 md:grid-cols-2">
		<div class="shadcn-child-skeleton aspect-square w-full"></div>
		<div class="space-y-5 py-4">
			<div class="shadcn-child-skeleton h-10 w-3/4"></div>
			<div class="shadcn-child-skeleton h-6 w-24"></div>
			<div class="shadcn-child-skeleton h-16 w-full"></div>
			<div class="shadcn-child-skeleton h-11 w-40"></div>
		</div>
	</div>
<?php elseif ( 'account' === $layout ) : ?>
	<div class="mx-auto max-w-md space-y-5">
		<div class="shadcn-child-skeleton mx-auto h-8 w-44"></div>
		<div class="shadcn-child-skeleton h-10 w-full"></div>
		<div class="shadcn-child-skeleton h-11 w-full"></div>
		<div class="shadcn-child-skeleton h-11 w-full"></div>
		<div class="shadcn-child-skeleton h-11 w-32"></div>
	</div>
<?php elseif ( 'empty-cart' === $layout ) : ?>
	<div class="mx-auto max-w-lg space-y-5 pt-8 text-center">
		<div class="shadcn-child-skeleton mx-auto size-12"></div>
		<div class="shadcn-child-skeleton mx-auto h-8 w-48"></div>
		<div class="shadcn-child-skeleton mx-auto h-11 w-36"></div>
	</div>
<?php elseif ( 'cart' === $layout || 'checkout' === $layout ) : ?>
	<div class="shadcn-child-skeleton h-8 w-40"></div>
	<div class="grid items-start gap-6 md:grid-cols-3">
		<div class="space-y-4 md:col-span-2">
			<?php if ( 'cart' === $layout ) : ?>
				<div class="flex items-start gap-4 rounded bg-card p-5">
					<div class="shadcn-child-skeleton size-16 shrink-0"></div>
					<div class="flex-1 space-y-3">
						<div class="shadcn-child-skeleton h-5 w-3/5"></div>
						<div class="shadcn-child-skeleton h-4 w-16"></div>
						<div class="shadcn-child-skeleton h-8 w-28"></div>
					</div>
					<div class="shadcn-child-skeleton h-5 w-12"></div>
				</div>
			<?php else : ?>
				<div class="shadcn-child-skeleton h-6 w-40"></div>
				<div class="shadcn-child-skeleton h-11 w-full"></div>
				<div class="grid gap-4 sm:grid-cols-2">
					<div class="shadcn-child-skeleton h-11 w-full"></div>
					<div class="shadcn-child-skeleton h-11 w-full"></div>
				</div>
				<div class="shadcn-child-skeleton h-11 w-full"></div>
			<?php endif; ?>
		</div>
		<div class="space-y-4 rounded bg-card p-5">
			<div class="shadcn-child-skeleton h-6 w-2/3"></div>
			<div class="shadcn-child-skeleton h-4 w-full"></div>
			<div class="shadcn-child-skeleton h-4 w-full"></div>
			<div class="shadcn-child-skeleton h-11 w-full"></div>
		</div>
	</div>
<?php elseif ( 'tool' === $layout ) : ?>
	<div class="shadcn-child-skeleton h-10 w-3/5 max-w-md"></div>
	<div class="space-y-3">
		<div class="shadcn-child-skeleton h-5 w-24"></div>
		<div class="shadcn-child-skeleton h-72 w-full"></div>
		<div class="flex gap-3">
			<div class="shadcn-child-skeleton h-11 w-40"></div>
			<div class="shadcn-child-skeleton h-11 w-20"></div>
		</div>
	</div>
<?php elseif ( 'collection' === $layout || 'home' === $layout ) : ?>
	<?php if ( 'home' === $layout ) : ?>
		<div class="space-y-5 py-10 text-center">
			<div class="shadcn-child-skeleton mx-auto h-12 w-4/5 max-w-lg"></div>
			<div class="shadcn-child-skeleton mx-auto h-5 w-3/4 max-w-md"></div>
			<div class="shadcn-child-skeleton mx-auto h-11 w-36"></div>
		</div>
	<?php else : ?>
		<div class="shadcn-child-skeleton h-8 w-40"></div>
	<?php endif; ?>
	<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
		<?php for ( $index = 0; $index < 3; ++$index ) : ?>
			<div class="space-y-4 rounded bg-card p-5">
				<?php if ( 'collection' === $layout ) : ?>
					<div class="shadcn-child-skeleton aspect-video w-full"></div>
				<?php endif; ?>
				<div class="shadcn-child-skeleton h-5 w-3/5"></div>
				<div class="shadcn-child-skeleton h-4 w-4/5"></div>
			</div>
		<?php endfor; ?>
	</div>
<?php else : ?>
	<div class="mx-auto max-w-3xl space-y-5">
		<div class="shadcn-child-skeleton h-10 w-3/4"></div>
		<div class="shadcn-child-skeleton h-4 w-full"></div>
		<div class="shadcn-child-skeleton h-4 w-full"></div>
		<div class="shadcn-child-skeleton h-4 w-4/5"></div>
	</div>
<?php endif; ?>
