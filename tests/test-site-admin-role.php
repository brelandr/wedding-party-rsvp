<?php
/**
 * Wedding Site Admin role boundary tests.
 *
 * @package Wedding_Party_RSVP
 */

/**
 * Class Test_WGRSVP_Site_Admin_Role
 */
class Test_WGRSVP_Site_Admin_Role extends WP_UnitTestCase {

	/**
	 * @return void
	 */
	public function set_up() {
		parent::set_up();
		if ( class_exists( 'WGRSVP_Site_Admin_Role', false ) ) {
			WGRSVP_Site_Admin_Role::sync_on_activation();
		}
		if ( class_exists( 'WGRSVP_Coordinator_Role', false ) ) {
			WGRSVP_Coordinator_Role::sync_on_activation();
		}
	}

	/**
	 * Author and editor are not assignable (unfiltered_html boundary).
	 */
	public function test_assignable_roles_exclude_editor_author() {
		$roles = WGRSVP_Site_Admin_Role::assignable_roles();
		$this->assertContains( WGRSVP_Site_Admin_Role::ROLE_SLUG, $roles );
		$this->assertContains( 'subscriber', $roles );
		$this->assertNotContains( 'editor', $roles );
		$this->assertNotContains( 'author', $roles );
		$this->assertNotContains( 'administrator', $roles );
	}

	/**
	 * Site admin cannot edit an editor account.
	 */
	public function test_site_admin_cannot_edit_editor() {
		$sa = self::factory()->user->create( array( 'role' => WGRSVP_Site_Admin_Role::ROLE_SLUG ) );
		$ed = self::factory()->user->create( array( 'role' => 'editor' ) );
		wp_set_current_user( $sa );
		$this->assertFalse( current_user_can( 'edit_user', $ed ) );
		$this->assertFalse( WGRSVP_Site_Admin_Role::target_roles_are_assignable( array( 'editor' ) ) );
		$this->assertTrue( WGRSVP_Site_Admin_Role::target_roles_are_assignable( array( 'subscriber' ) ) );
		$this->assertTrue( WGRSVP_Site_Admin_Role::target_roles_are_assignable( array( WGRSVP_Site_Admin_Role::ROLE_SLUG ) ) );
	}

	/**
	 * Editable roles filter drops editor for site-admin-only users.
	 */
	public function test_editable_roles_filtered() {
		$sa = self::factory()->user->create( array( 'role' => WGRSVP_Site_Admin_Role::ROLE_SLUG ) );
		wp_set_current_user( $sa );
		$roles = get_editable_roles();
		$this->assertArrayNotHasKey( 'editor', $roles );
		$this->assertArrayNotHasKey( 'author', $roles );
		$this->assertArrayNotHasKey( 'administrator', $roles );
	}

	/**
	 * Dual-role administrator + wedding_site_admin is not restricted by map_meta_cap.
	 */
	public function test_dual_role_admin_not_restricted() {
		$uid = self::factory()->user->create( array( 'role' => 'administrator' ) );
		$user = new WP_User( $uid );
		$user->add_role( WGRSVP_Site_Admin_Role::ROLE_SLUG );
		$ed = self::factory()->user->create( array( 'role' => 'editor' ) );
		wp_set_current_user( $uid );
		$this->assertTrue( current_user_can( 'manage_options' ) );
		$this->assertTrue( current_user_can( 'edit_user', $ed ) );
		$this->assertFalse( WGRSVP_Site_Admin_Role::is_site_admin_only() );
	}
}
