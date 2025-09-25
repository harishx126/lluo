{{-- resources/views/components/options-menu.blade.php --}}
@props(['thread' => null, 'post' => null])

                      <div class="menu-container">
            
       <span class="menu-button">     <i class="fas fa-ellipsis-h"></i></span>
                        <ul class="options-menu" id="options-menu" role="menu">
 
              
                    <li>
                        <div href="#" role="menuitem">
                              <i id="FlagT" data-feather="flag" class="align-middle"></i>
                            <span>Flag</span>
                        </div>
                    </li>
                          <li class="separator"></li>
                    @if($thread)
                                       <li>
                        <div  id="ShareT" class="share-btn" data-share-id="{{ $thread->id }}"role="menuitem">
                               <i data-feather="share-2" class="align-middle"></i>
                            <span>Share</span>
                        </div>
                    </li>
                    @if ($thread->user_id === auth()->id())
                    <li class="separator"></li>                    
                    <li>
                        <div class="delete-button" data-type="thread" data-Deleteid="{{ $thread->id }}" role="menuitem">
                             <i id="DeleteT" data-feather="trash-2" class="align-middle"></i>
                            <span>Delete</span>
                        </div>
                    </li>
                    @else
                    <li class="separator"></li>
                    <li>
                        <div href="#" class="destructive" role="menuitem">
                              <i id="ReportT" data-feather="alert-circle" class="align-middle"></i>
                            <span>Report</span>
                        </div>
                    </li>
                    @endif
                    @endif
                     @if($post)
                    <li>
                        <div  id="ShareT" class="share-btn" data-Shareid="{{ $post->id }}"role="menuitem">
                               <i data-feather="share-2" class="align-middle"></i>
                            <span>Share</span>
                        </div>
                    </li>
                    @if ($post->user_id === auth()->id())
                    <li class="separator"></li>                    
                    <li>
                        <div class="delete-button" data-type="post" data-Deleteid="{{ $post->id }}" role="menuitem">
                             <i id="DeleteT" data-feather="trash-2" class="align-middle"></i>
                            <span>Delete</span>
                        </div>
                    </li>
                    @else
                    <li class="separator"></li>
                    <li>
                        <div href="#" class="destructive" role="menuitem">
                              <i id="ReportT" data-feather="alert-circle" class="align-middle"></i>
                            <span>Reportt</span>
                        </div>
                    </li>
                    @endif
                    @endif
                </ul>
                </div>
                

