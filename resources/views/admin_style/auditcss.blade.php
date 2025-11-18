<style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fa; }
        .app-container { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: linear-gradient(180deg, #2d3748 0%, #1a202c 100%); color: white; padding: 20px 0; position: fixed; height: 100vh; }
        .sidebar-header { padding: 0 20px 30px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .logo { font-size: 28px; font-weight: bold; }
        .nav-menu { margin-top: 20px; }
        .nav-item { padding: 12px 20px; display: flex; align-items: center; gap: 12px; color: rgba(255,255,255,0.7); text-decoration: none; transition: all 0.3s ease; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.1); color: white; border-left: 3px solid #667eea; }
        .main-content { flex: 1; margin-left: 260px; }
        .content-area { padding: 40px; max-width: 1100px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-title { font-size: 32px; color: #1a202c; }
        .filters-bar { background: white; padding: 20px; border-radius: 12px; margin-bottom: 25px; display: flex; gap: 15px; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .filter-group { flex: 1; }
        .filter-group label { display: block; margin-bottom: 5px; font-size: 13px; color: #666; font-weight: 600; }
        .filter-group select { width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 6px; font-size: 14px; }
        .btn { padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; }
        .btn-secondary { background: white; color: #667eea; border: 2px solid #667eea; }
        .btn-secondary:hover { background: #667eea; color: white; }
        .summary-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); text-align: center; }
        .stat-icon { font-size: 40px; margin-bottom: 10px; }
        .stat-value { font-size: 36px; font-weight: bold; margin-bottom: 5px; }
        .stat-label { color: #666; font-size: 14px; }
        .audit-card { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; border-left: 5px solid; transition: transform 0.2s ease; }
        .audit-card:hover { transform: translateX(5px); }
        .audit-card.critical { border-color: #dc2626; }
        .audit-card.warning { border-color: #f59e0b; }
        .audit-card.info { border-color: #3b82f6; }
        .audit-header { display: flex; align-items: flex-start; gap: 15px; margin-bottom: 15px; }
        .audit-icon { font-size: 32px; }
        .audit-content { flex: 1; }
        .audit-title { font-size: 18px; font-weight: 600; color: #1a202c; margin-bottom: 8px; }
        .audit-category { display: inline-block; padding: 4px 10px; background: #f3f4f6; border-radius: 12px; font-size: 11px; color: #666; font-weight: 600; text-transform: uppercase; margin-bottom: 10px; }
        .audit-description { color: #666; line-height: 1.6; margin-bottom: 15px; }
        .audit-details { background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 15px; }
        .detail-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; }
        .detail-row:last-child { margin-bottom: 0; }
        .detail-label { color: #666; font-weight: 600; }
        .detail-value { color: #1a202c; font-weight: 600; }
        .audit-recommendation { background: #eff6ff; border-left: 3px solid #3b82f6; padding: 12px 15px; border-radius: 6px; margin-bottom: 15px; }
        .recommendation-label { font-weight: 600; color: #1e40af; font-size: 13px; margin-bottom: 5px; }
        .recommendation-text { color: #1e40af; font-size: 14px; }
        .audit-actions { display: flex; gap: 10px; }
        .action-btn { padding: 8px 16px; border: none; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s ease; }
        .action-resolve { background: #d1fae5; color: #059669; }
        .action-resolve:hover { background: #059669; color: white; }
        .action-ignore { background: #f3f4f6; color: #666; }
        .action-ignore:hover { background: #e5e7eb; }
        .action-details { background: #dbeafe; color: #1e40af; }
        .action-details:hover { background: #1e40af; color: white; }
        .success-banner { background: #d1fae5; border: 2px solid #6ee7b7; border-radius: 12px; padding: 20px; margin-bottom: 25px; display: flex; align-items: center; gap: 15px; }
        .success-icon { font-size: 40px; }
        .success-content h3 { color: #059669; font-size: 18px; margin-bottom: 5px; }
        .success-content p { color: #047857; font-size: 14px; }
        .back-link { position: fixed; bottom: 20px; right: 20px; background: white; color: #667eea; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    </style>
